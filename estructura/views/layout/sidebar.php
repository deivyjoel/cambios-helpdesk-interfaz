<?php
// Determinar la página activa para resaltar en el menú
$current_controller = isset($_GET['c']) ? strtolower($_GET['c']) : 'dashboard';
$current_action = isset($_GET['a']) ? strtolower($_GET['a']) : 'index';

function isActive($controller, $action = '') {
    global $current_controller, $current_action;
    if ($current_controller !== $controller) return '';
    if ($action && $current_action !== $action) return '';
    return 'mm-active';
}

function isMenuOpen($controller) {
    global $current_controller;
    return ($current_controller === $controller) ? 'mm-show' : '';
}

$is_admin = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin';
$is_tecnico = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'tecnico';
$is_usuario = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'usuario';
?>

<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                <!-- ═══════ PRINCIPAL ═══════ -->
                <li class="menu-title" data-key="t-menu">Principal</li>

                <?php if (!$is_usuario): ?>
                <!-- Dashboard -->
                <li class="<?php echo isActive('dashboard'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=dashboard">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (!$is_tecnico): ?>
                <!-- Nuevo Ticket -->
                <li class="<?php echo isActive('tickets', 'nuevo'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=tickets&a=nuevo">
                        <i data-feather="plus-circle"></i>
                        <span>Nuevo Ticket</span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Bandeja de Tickets -->
                <li class="<?php echo isActive('tickets', 'index'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=tickets&a=index">
                        <i data-feather="inbox"></i>
                        <span>Bandeja de Tickets</span>
                    </a>
                </li>

                <!-- Seguimiento -->
                <li class="<?php echo isActive('seguimiento'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=seguimiento&a=consulta">
                        <i data-feather="search"></i>
                        <span>Seguimiento</span>
                    </a>
                </li>

                <!-- Notificaciones -->
                <li class="<?php echo isActive('notificaciones'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=notificaciones&a=index">
                        <i data-feather="bell"></i>
                        <span>Notificaciones</span>
                    </a>
                </li>

                <?php if ($is_admin || $is_tecnico): ?>
                <!-- ═══════ GESTIÓN ═══════ -->
                <li class="menu-title mt-2" data-key="t-gestion">Gestión</li>
                <?php endif; ?>

                <?php if ($is_admin): ?>
                <!-- Usuarios -->
                <li class="<?php echo isActive('usuarios'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=usuarios&a=index">
                        <i data-feather="users"></i>
                        <span>Usuarios</span>
                    </a>
                </li>

                <!-- Roles -->
                <li class="<?php echo isActive('roles'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=roles&a=index">
                        <i data-feather="shield"></i>
                        <span>Roles</span>
                    </a>
                </li>

                <!-- Áreas -->
                <li class="<?php echo isActive('areas'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=areas&a=index">
                        <i data-feather="briefcase"></i>
                        <span>Áreas</span>
                    </a>
                </li>

                <!-- Categorías -->
                <li class="<?php echo isActive('categorias'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=categorias&a=index">
                        <i data-feather="layers"></i>
                        <span>Categorías</span>
                    </a>
                </li>

                <!-- Prioridades -->
                <li class="<?php echo isActive('prioridades'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=prioridades&a=index">
                        <i data-feather="alert-triangle"></i>
                        <span>Prioridades</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($is_admin || $is_tecnico): ?>
                <!-- Encuestas -->
                <li class="<?php echo isActive('encuestas'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=encuestas&a=resultados">
                        <i data-feather="star"></i>
                        <span>Encuestas</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($is_admin): ?>
                <!-- ═══════ INDICADORES ═══════ -->
                <li class="menu-title mt-2" data-key="t-indicadores">Indicadores</li>

                <!-- I1: Tiempo de Resolución -->
                <li class="<?php echo isActive('indicadores', 'i1'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=indicadores&a=i1">
                        <i data-feather="clock"></i>
                        <span>I1: Tiempo de Resolución</span>
                    </a>
                </li>

                <!-- I2: Nivel de Seguimiento -->
                <li class="<?php echo isActive('indicadores', 'i2'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=indicadores&a=i2">
                        <i data-feather="eye"></i>
                        <span>I2: Nivel de Seguimiento</span>
                    </a>
                </li>

                <!-- I3: Tickets Gestionados -->
                <li class="<?php echo isActive('indicadores', 'i3'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=indicadores&a=i3">
                        <i data-feather="trending-up"></i>
                        <span>I3: Tickets Gestionados</span>
                    </a>
                </li>

                <!-- I4: Nivel de Satisfacción -->
                <li class="<?php echo isActive('indicadores', 'i4'); ?>">
                    <a href="<?php echo BASE_URL; ?>?c=indicadores&a=i4">
                        <i data-feather="smile"></i>
                        <span>I4: Nivel de Satisfacción</span>
                    </a>
                </li>
                <?php endif; ?>

            </ul>

            <div class="card sidebar-alert border-0 text-center mx-4 mb-0 mt-5">
                <div class="card-body">
                    <img src="<?php echo BASE_URL; ?>assets/images/giftbox.png" alt="">
                    <div class="mt-4">
                        <h5 class="alertcard-title font-size-16"><?php echo APP_INSTITUTION; ?></h5>
                        <p class="font-size-13"><?php echo APP_SUBTITLE; ?></p>
                        <span class="badge bg-primary rounded-pill px-3">v<?php echo APP_VERSION; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
