<?php
// Determinar la página activa para resaltar en el menú
$current_controller = isset($_GET['c']) ? strtolower($_GET['c']) : 'dashboard';
$current_action = isset($_GET['a']) ? strtolower($_GET['a']) : 'index';

function isActive($action, $controller = '') {
    global $current_controller, $current_action;
    if ($controller && $current_controller !== $controller) return '';
    if ($current_action === $action) return 'active';
    return '';
}

function isMenuOpen($controller) {
    global $current_controller;
    return ($current_controller === $controller) ? 'show' : '';
}

$is_admin = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin';
$is_tecnico = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'tecnico';
$is_usuario = isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'usuario';
?>
<div class="startbar d-print-none">
    <!--start brand-->
    <div class="brand">
        <a href="<?php echo BASE_URL; ?>?c=dashboard" class="logo">
            <span>
                <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.png" alt="logo-small" class="logo-sm">
            </span>
            <span class="">
                <img src="<?php echo BASE_URL; ?>assets/images/logo-light.png" alt="logo-large" class="logo-lg logo-light">
                <img src="<?php echo BASE_URL; ?>assets/images/logo-dark.png" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>
    <!--end brand-->
    <!--start startbar-menu-->
    <div class="startbar-menu">
        <div class="startbar-collapse" id="startbarCollapse" data-simplebar>
            <div class="d-flex align-items-start flex-column w-100">
                <!-- Navigation -->
                <ul class="navbar-nav mb-auto w-100">
                    
                    <!-- ═══════ PRINCIPAL ═══════ -->
                    <li class="menu-label mt-2">
                        <span>Principal</span>
                    </li>

                    <?php if (!$is_usuario): ?>
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'dashboard'); ?>" href="<?php echo BASE_URL; ?>?c=dashboard">
                            <i class="iconoir-report-columns menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if (!$is_tecnico): ?>
                    <!-- Nuevo Ticket -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('nuevo', 'tickets'); ?>" href="<?php echo BASE_URL; ?>?c=tickets&a=nuevo">
                            <i class="iconoir-page-plus menu-icon"></i>
                            <span>Nuevo Ticket</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <!-- Bandeja de Tickets -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'tickets'); ?>" href="<?php echo BASE_URL; ?>?c=tickets&a=index">
                            <i class="iconoir-mail-in menu-icon"></i>
                            <span>Bandeja de Tickets</span>
                        </a>
                    </li>

                    <!-- Seguimiento -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('consulta', 'seguimiento'); ?>" href="<?php echo BASE_URL; ?>?c=seguimiento&a=consulta">
                            <i class="iconoir-search menu-icon"></i>
                            <span>Seguimiento</span>
                        </a>
                    </li>

                    <!-- Notificaciones -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'notificaciones'); ?>" href="<?php echo BASE_URL; ?>?c=notificaciones&a=index">
                            <i class="iconoir-bell menu-icon"></i>
                            <span>Notificaciones</span>
                        </a>
                    </li>

                    <?php if ($is_admin || $is_tecnico): ?>
                    <!-- ═══════ GESTIÓN ═══════ -->
                    <li class="menu-label mt-2">
                        <small class="label-border">
                            <div class="border_left hidden-xs"></div>
                            <div class="border_right"></div>
                        </small>
                        <span>Gestión</span>
                    </li>
                    <?php endif; ?>

                    <?php if ($is_admin): ?>
                    <!-- Usuarios -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'usuarios'); ?>" href="<?php echo BASE_URL; ?>?c=usuarios&a=index">
                            <i class="iconoir-community menu-icon"></i>
                            <span>Usuarios</span>
                        </a>
                    </li>

                    <!-- Roles -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'roles'); ?>" href="<?php echo BASE_URL; ?>?c=roles&a=index">
                            <i class="iconoir-key menu-icon"></i>
                            <span>Roles</span>
                        </a>
                    </li>

                    <!-- Áreas -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'areas'); ?>" href="<?php echo BASE_URL; ?>?c=areas&a=index">
                            <i class="iconoir-building menu-icon"></i>
                            <span>Áreas</span>
                        </a>
                    </li>

                    <!-- Categorías -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'categorias'); ?>" href="<?php echo BASE_URL; ?>?c=categorias&a=index">
                            <i class="iconoir-multiple-pages menu-icon"></i>
                            <span>Categorías</span>
                        </a>
                    </li>

                    <!-- Prioridades -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index', 'prioridades'); ?>" href="<?php echo BASE_URL; ?>?c=prioridades&a=index">
                            <i class="iconoir-alarm menu-icon"></i>
                            <span>Prioridades</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($is_admin || $is_tecnico): ?>
                    <!-- Encuestas (movida a Gestión) -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('resultados', 'encuestas'); ?>" href="<?php echo BASE_URL; ?>?c=encuestas&a=resultados">
                            <i class="iconoir-star menu-icon"></i>
                            <span>Encuestas</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($is_admin): ?>
                    <!-- ═══════ INDICADORES ═══════ -->
                    <li class="menu-label mt-2">
                        <small class="label-border">
                            <div class="border_left hidden-xs"></div>
                            <div class="border_right"></div>
                        </small>
                        <span>Indicadores</span>
                    </li>

                    <!-- I1: Tiempo promedio de resolución de tickets -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('i1', 'indicadores'); ?>" href="<?php echo BASE_URL; ?>?c=indicadores&a=i1">
                            <i class="iconoir-timer menu-icon"></i>
                            <span>I1: Tiempo de Resolución</span>
                        </a>
                    </li>

                    <!-- I2: Nivel de seguimiento de cada solicitud -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('i2', 'indicadores'); ?>" href="<?php echo BASE_URL; ?>?c=indicadores&a=i2">
                            <i class="iconoir-eye menu-icon"></i>
                            <span>I2: Nivel de Seguimiento</span>
                        </a>
                    </li>

                    <!-- I3: Número de tickets gestionados -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('i3', 'indicadores'); ?>" href="<?php echo BASE_URL; ?>?c=indicadores&a=i3">
                            <i class="iconoir-stats-up-square menu-icon"></i>
                            <span>I3: Tickets Gestionados</span>
                        </a>
                    </li>

                    <!-- I4: Nivel de satisfacción con la atención recibida por TI -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('i4', 'indicadores'); ?>" href="<?php echo BASE_URL; ?>?c=indicadores&a=i4">
                            <i class="iconoir-emoji-satisfied menu-icon"></i>
                            <span>I4: Nivel de Satisfacción</span>
                        </a>
                    </li>
                    <?php endif; ?>

                </ul><!--end navbar-nav-->
                <div class="update-msg text-center mx-2 mb-4 p-4 shadow-none">
                    <div class="d-flex justify-content-center align-items-center thumb-xl update-icon-box rounded-circle mx-auto bg-primary-subtle">
                        <i class="iconoir-building fs-1 text-primary"></i>
                    </div>
                    <h5 class="mt-3 fs-16 fw-bold"><?php echo APP_INSTITUTION; ?></h5>
                    <p class="mb-3 text-muted fs-13"><?php echo APP_SUBTITLE; ?></p>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">v<?php echo APP_VERSION; ?></span>
                </div>
            </div>
        </div><!--end startbar-collapse-->
    </div><!--end startbar-menu-->
</div><!--end startbar-->
<div class="startbar-overlay d-print-none"></div>
