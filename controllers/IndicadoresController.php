<?php
/**
 * Indicadores Controller
 * Acceso exclusivo para administradores.
 */

class IndicadoresController {

    private function soloAdmin() {
        if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
    }

    public function i1($pdo) {
        $this->soloAdmin();
        $title = "I1: Tiempo promedio de resolución de tickets";
        require_once __DIR__ . '/../views/indicadores/i1.php';
    }

    public function i2($pdo) {
        $this->soloAdmin();
        $title = "I2: Nivel de seguimiento de cada solicitud";
        require_once __DIR__ . '/../views/indicadores/i2.php';
    }

    public function i3($pdo) {
        $this->soloAdmin();
        $title = "I3: Número de tickets gestionados en un periodo determinado";
        require_once __DIR__ . '/../views/indicadores/i3.php';
    }

    public function i4($pdo) {
        $this->soloAdmin();
        $title = "I4: Nivel de satisfacción con la atención recibida por TI";
        require_once __DIR__ . '/../views/indicadores/i4.php';
    }
}
