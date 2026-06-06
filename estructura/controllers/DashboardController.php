<?php

class DashboardController {
    
    public function index($pdo) {
        // Variables para la vista
        $title = 'Dashboard';
        
        // KPIs placeholder (conectar a queries reales)
        $kpi_tiempo = 0;
        $kpi_trazabilidad = 0;
        $kpi_productividad = 0;
        $kpi_satisfaccion = 0;
        
        // Resumen
        $resumen = [
            'pendientes' => 0,
            'en_proceso' => 0,
            'atendidos' => 0,
            'observados' => 0,
            'cerrados' => 0,
            'total' => 0,
            'hoy' => 0,
            'sla_vencidos' => 0,
        ];
        
        $ultimos_tickets = [];
        $por_mes = [];
        
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
