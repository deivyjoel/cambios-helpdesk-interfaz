<?php
/**
 * Ticket Model
 */

class Ticket {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Crear un nuevo ticket
    public function create($data) {
        $sql = "INSERT INTO tickets (
                    numero_ticket, tipo, categoria_id, asunto, descripcion, 
                    usuario_registro_id, area_origen_id, area_destino_id, prioridad_id, 
                    estado, fecha_limite_sla
                ) VALUES (
                    :numero, :tipo, :categoria_id, :asunto, :descripcion, 
                    :usuario_id, :area_origen_id, :area_destino_id, :prioridad_id, 
                    'pendiente', :fecha_limite
                )";
        
        $stmt = $this->pdo->prepare($sql);
        if ($stmt->execute($data)) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    // Generar número de ticket correlativo
    public function generateTicketNumber() {
        $year = date('Y');
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM tickets WHERE YEAR(fecha_registro) = $year");
        $row = $stmt->fetch();
        $correlative = str_pad($row['total'] + 1, 6, '0', STR_PAD_LEFT);
        return "TK-{$year}-{$correlative}";
    }

    // Listar tickets (con filtros)
    public function getAll($filters = []) {
        $sql = "SELECT t.*, 
                       c.nombre AS categoria_nombre, 
                       p.nombre AS prioridad_nombre, p.color AS prioridad_color,
                       u.nombres AS solicitante_nombre, u.apellidos AS solicitante_apellido,
                       ut.nombres AS tecnico_nombre, ut.apellidos AS tecnico_apellido,
                       ao.nombre AS area_origen,
                       ad.nombre AS area_destino
                FROM tickets t
                LEFT JOIN categorias c ON t.categoria_id = c.id
                LEFT JOIN prioridades p ON t.prioridad_id = p.id
                LEFT JOIN usuarios u ON t.usuario_registro_id = u.id
                LEFT JOIN usuarios ut ON t.tecnico_asignado_id = ut.id
                LEFT JOIN areas ao ON t.area_origen_id = ao.id
                LEFT JOIN areas ad ON t.area_destino_id = ad.id
                WHERE 1=1";
        
        if (!empty($filters['estado'])) {
            $sql .= " AND t.estado = " . $this->pdo->quote($filters['estado']);
        }

        if (!empty($filters['usuario_id'])) {
            $sql .= " AND t.usuario_registro_id = " . intval($filters['usuario_id']);
        }

        if (!empty($filters['area_destino_id'])) {
            $sql .= " AND t.area_destino_id = " . intval($filters['area_destino_id']);
        }

        if (!empty($filters['tecnico_asignado_id'])) {
            $sql .= " AND t.tecnico_asignado_id = " . intval($filters['tecnico_asignado_id']);
        }

        if (isset($filters['unassigned']) && $filters['unassigned'] === true) {
            $sql .= " AND t.tecnico_asignado_id IS NULL";
        }

        $sql .= " ORDER BY t.fecha_registro DESC";
        
        return $this->pdo->query($sql)->fetchAll();
    }

    // --- MÉTODOS PARA DASHBOARD / KPIs (INDICADORES DE TESIS) ---

    // KPI 1: Tiempo promedio de resolución de tickets (Horas)
    // Formula: Sumatoria(T_Cierre - T_Registro) / Total_Tickets_Cerrados
    public function getPromedioResolucionHoras() {
        $stmt = $this->pdo->query("
            SELECT AVG(TIMESTAMPDIFF(MINUTE, fecha_registro, IFNULL(fecha_cierre, fecha_atencion))) / 60 as promedio 
            FROM tickets 
            WHERE estado IN ('atendido', 'cerrado') AND (fecha_cierre IS NOT NULL OR fecha_atencion IS NOT NULL)
        ");
        $res = $stmt->fetch();
        return round($res['promedio'] ?? 0, 1);
    }

    // KPI 2: Nivel de seguimiento de cada solicitud (Porcentaje de Trazabilidad)
    // Formula: (Tickets con Historial Completo / Total de Tickets) * 100
    // Lógica: Historial completo = Al menos 2 fases/movimientos registrados (ej. Registro -> Atendido)
    public function getTrazabilidadPorcentaje() {
        $stmt = $this->pdo->query("
            SELECT IFNULL(
                (SELECT COUNT(*) FROM (SELECT ticket_id FROM movimientos GROUP BY ticket_id HAVING COUNT(*) > 1) as t_completos) * 100 
                / NULLIF((SELECT COUNT(*) FROM tickets), 0)
            , 0) as porcentaje
        ");
        $res = $stmt->fetch();
        return round($res['porcentaje'] ?? 0, 1);
    }

    // KPI 3: Productividad Operativa (Volumen de atención mensual)
    // Formula: Sumatoria(Tickets atendidos en el periodo)
    public function getProductividadMensual() {
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as total 
            FROM tickets 
            WHERE estado IN ('atendido','cerrado') 
            AND IFNULL(fecha_cierre, fecha_atencion) >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
        ");
        $res = $stmt->fetch();
        return $res['total'] ?? 0;
    }

    // KPI 4: Nivel de satisfacción con la atención recibida por TI (Promedio real de Encuestas)
    // Formula: Sumatoria(Puntuación) / Total Encuestas
    public function getSatisfaccionPromedio() {
        $stmt = $this->pdo->query("SELECT AVG(puntuacion) as promedio FROM encuestas");
        $res = $stmt->fetch();
        return round($res['promedio'] ?? 0, 1);
    }

    // Resumen de estados y métricas rápidas para el dashboard
    public function getResumenEstados() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as pendientes,
                    COUNT(CASE WHEN estado = 'en_proceso' THEN 1 END) as en_proceso,
                    COUNT(CASE WHEN estado = 'atendido' THEN 1 END) as atendidos,
                    COUNT(CASE WHEN estado = 'observado' THEN 1 END) as observados,
                    COUNT(CASE WHEN estado = 'cerrado' THEN 1 END) as cerrados,
                    COUNT(CASE WHEN DATE(fecha_registro) = CURRENT_DATE() THEN 1 END) as hoy,
                    COUNT(CASE WHEN fecha_limite_sla < NOW() AND estado NOT IN ('atendido', 'cerrado') THEN 1 END) as sla_vencidos
                FROM tickets";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tickets por tipo (Incidente / Solicitud / Trámite)
    public function getTicketsPorTipo() {
        $stmt = $this->pdo->query("SELECT tipo, COUNT(*) as total FROM tickets GROUP BY tipo");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Histórico de últimos N meses (Registrados vs Atendidos)
    public function getTicketsHistorico($meses = 1) {
        $meses = intval($meses);
        $sql = "
            SELECT 
                DATE_FORMAT(fecha, '%Y-%m') as mes,
                SUM(reg) as registrados,
                SUM(atend) as atendidos
            FROM (
                SELECT fecha_registro as fecha, 1 as reg, 0 as atend FROM tickets
                UNION ALL
                SELECT fecha_atencion as fecha, 0 as reg, 1 as atend FROM tickets WHERE fecha_atencion IS NOT NULL
            ) as t
            WHERE fecha >= DATE_SUB(CURRENT_DATE(), INTERVAL $meses MONTH)
            GROUP BY mes ORDER BY mes ASC
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener los últimos N tickets con detalles
    public function getUltimosTickets($limit = 8) {
        $stmt = $this->pdo->prepare("
            SELECT t.*, 
                   u.nombres AS solicitante_nombre, u.apellidos AS solicitante_apellido,
                   ut.nombres AS tecnico_nombre, ut.apellidos AS tecnico_apellido,
                   c.nombre AS categoria_nombre, p.nombre AS prioridad_nombre, p.color AS prioridad_color
            FROM tickets t
            LEFT JOIN usuarios u ON t.usuario_registro_id = u.id
            LEFT JOIN usuarios ut ON t.tecnico_asignado_id = ut.id
            LEFT JOIN categorias c ON t.categoria_id = c.id
            LEFT JOIN prioridades p ON t.prioridad_id = p.id
            ORDER BY t.fecha_registro DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', intval($limit), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener un ticket por ID (Detallado)
    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT t.*, 
                   u.nombres as solicitante_nombre, u.apellidos as solicitante_apellido,
                   ao.nombre as area_origen,
                   ad.nombre as area_destino,
                   ut.nombres as tecnico_nombre, ut.apellidos as tecnico_apellido,
                   aut.nombre as tecnico_area_nombre,
                   c.nombre as categoria_nombre, p.nombre as prioridad_nombre
            FROM tickets t
            LEFT JOIN usuarios u ON t.usuario_registro_id = u.id
            LEFT JOIN areas ao ON t.area_origen_id = ao.id
            LEFT JOIN areas ad ON t.area_destino_id = ad.id
            LEFT JOIN usuarios ut ON t.tecnico_asignado_id = ut.id
            LEFT JOIN areas aut ON ut.area_id = aut.id
            LEFT JOIN categorias c ON t.categoria_id = c.id
            LEFT JOIN prioridades p ON t.prioridad_id = p.id
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ASIGNAR TÉCNICO (Derivación)
    public function assignToTechnician($ticketId, $tecnicoId) {
        $stmt = $this->pdo->prepare("
            UPDATE tickets SET 
                tecnico_asignado_id = :tecnico_id, 
                estado = 'en_proceso',
                fecha_atencion = IF(fecha_atencion IS NULL, NOW(), fecha_atencion)
            WHERE id = :id
        ");
        return $stmt->execute([
            'tecnico_id' => $tecnicoId,
            'id' => $ticketId
        ]);
    }

    // ADJUNTOS: Registrar un archivo asociado a un ticket
    public function addAttachment($ticketId, $nombreOriginal, $nombreArchivo, $extension, $ruta) {
        $sql = "INSERT INTO adjuntos (ticket_id, nombre_original, nombre_archivo, extension, ruta) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->pdo->prepare($sql)->execute([$ticketId, $nombreOriginal, $nombreArchivo, $extension, $ruta]);
    }

    // ADJUNTOS: Obtener archivos de un ticket
    public function getAttachments($ticketId) {
        $stmt = $this->pdo->prepare("SELECT * FROM adjuntos WHERE ticket_id = ? ORDER BY fecha_subida ASC");
        $stmt->execute([$ticketId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ENCUESTAS: Obtener tickets resueltos o cerrados pendientes de calificación por el usuario
    public function getEncuestasPendientes($userId) {
        $stmt = $this->pdo->prepare("
            SELECT t.id, t.numero_ticket, t.asunto
            FROM tickets t
            LEFT JOIN encuestas e ON t.id = e.ticket_id
            WHERE t.usuario_registro_id = ? 
            AND t.estado IN ('atendido')
            AND e.id IS NULL
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
