<?php
/**
 * Dashboard Controller
 * Pasa los KPIs a la vista
 */

class DashboardController {
    
    public function index($pdo) {
        // Bloqueo de seguridad: Usuarios no ven Dashboard
        if ($_SESSION['user_rol'] === 'usuario') {
            header('Location: ' . BASE_URL . '?c=tickets&a=index');
            exit;
        }

        // Cargar Modelo Ticket
        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);

        // Filtro de periodo temporal (Default: 1 mes)
        $periodo = isset($_GET['periodo']) ? intval($_GET['periodo']) : 1;
        $periodos_validos = [1, 6, 12];
        if (!in_array($periodo, $periodos_validos)) {
            $periodo = 1;
        }

        // Obtener KPIs del modelo
        $kpi_tiempo        = $ticketModel->getPromedioResolucionHoras();
        $kpi_trazabilidad  = $ticketModel->getTrazabilidadPorcentaje();
        $kpi_productividad = $ticketModel->getProductividadMensual();
        $kpi_satisfaccion  = $ticketModel->getSatisfaccionPromedio();

        $resumen         = $ticketModel->getResumenEstados();
        $por_tipo        = $ticketModel->getTicketsPorTipo();
        $por_mes         = $ticketModel->getTicketsHistorico($periodo);
        $ultimos_tickets = $ticketModel->getUltimosTickets(8);

        // Renderizar Vista
        require_once __DIR__ . '/../views/dashboard/index.php';
    }

    // API: Obtener datos del gráfico (AJAX)
    public function chart_data($pdo) {
        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);
        
        $periodo = isset($_GET['periodo']) ? intval($_GET['periodo']) : 1;
        $data = $ticketModel->getTicketsHistorico($periodo);
        
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
