<?php
// Obtener datos del usuario en sesión
$user_nombre = isset($_SESSION['user_nombres']) ? $_SESSION['user_nombres'] : 'Usuario';
$user_apellido = isset($_SESSION['user_apellidos']) ? $_SESSION['user_apellidos'] : '';
$user_rol = isset($_SESSION['user_rol']) ? $_SESSION['user_rol'] : '';
$user_area = isset($_SESSION['user_area_nombre']) ? $_SESSION['user_area_nombre'] : '';
$user_avatar = isset($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'avatar-1.jpg';
$rol_display = isset($_SESSION['user_rol_nombre']) ? $_SESSION['user_rol_nombre'] : 'Usuario';
?>

<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="<?php echo BASE_URL; ?>?c=dashboard" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.svg" alt="" height="24">
                    </span>
                    <span class="logo-lg">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.svg" alt="" height="24"> <span class="logo-txt"><?php echo APP_NAME; ?></span>
                    </span>
                </a>

                <a href="<?php echo BASE_URL; ?>?c=dashboard" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.svg" alt="" height="24">
                    </span>
                    <span class="logo-lg">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.svg" alt="" height="24"> <span class="logo-txt"><?php echo APP_NAME; ?></span>
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-16 header-item" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>

            <!-- Welcome text -->
            <div class="d-none d-lg-flex align-items-center ms-2">
                <h5 class="mb-0 fw-semibold text-truncate">Bienvenido, <?php echo htmlspecialchars($user_nombre); ?>!</h5>
            </div>
        </div>

        <div class="d-flex">

            <!-- Dark/Light Mode -->
            <div class="dropdown d-none d-sm-inline-block">
                <button type="button" class="btn header-item" id="mode-setting-btn">
                    <i data-feather="moon" class="icon-lg layout-mode-dark"></i>
                    <i data-feather="sun" class="icon-lg layout-mode-light"></i>
                </button>
            </div>

            <!-- Notifications -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon position-relative" id="page-header-notifications-dropdown"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i data-feather="bell" class="icon-lg"></i>
                    <span class="badge bg-danger rounded-pill d-none" id="notif-badge">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0">Notificaciones</h6>
                            </div>
                            <div class="col-auto">
                                <a href="<?php echo BASE_URL; ?>?c=notificaciones" class="small text-reset text-decoration-underline">Ver todas</a>
                            </div>
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;" id="notif-list">
                        <a href="#" class="text-reset notification-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 avatar-sm me-3">
                                    <span class="avatar-title bg-primary rounded-circle font-size-16">
                                        <i class="bx bx-bell"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Sin notificaciones nuevas</h6>
                                    <div class="font-size-13 text-muted">
                                        <p class="mb-0">Las notificaciones aparecerán aquí</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-2 border-top d-grid">
                        <a class="btn btn-sm btn-link font-size-14 text-center" href="<?php echo BASE_URL; ?>?c=notificaciones">
                            <i class="mdi mdi-arrow-right-circle me-1"></i> <span>Ver Todas</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Settings -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item right-bar-toggle me-2">
                    <i data-feather="settings" class="icon-lg"></i>
                </button>
            </div>

            <!-- User Profile -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item bg-light-subtle border-start border-end" id="page-header-user-dropdown"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $user_avatar; ?>"
                        alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1 fw-medium"><?php echo htmlspecialchars($user_nombre); ?></span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <div class="d-flex align-items-center dropdown-item py-2 bg-light">
                        <div class="flex-shrink-0">
                            <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $user_avatar; ?>" alt="perfil" class="rounded-circle" width="36" height="36">
                        </div>
                        <div class="flex-grow-1 ms-2 text-truncate">
                            <h6 class="my-0 fw-medium text-dark font-size-13"><?php echo htmlspecialchars($user_nombre . ' ' . $user_apellido); ?></h6>
                            <small class="text-muted mb-0"><?php echo $rol_display; ?></small>
                        </div>
                    </div>
                    <div class="dropdown-divider mt-0"></div>
                    <small class="text-muted px-3 pb-1 d-block">Acceso Rápido</small>

                    <?php if ($user_rol === 'admin'): ?>
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=usuarios&a=index"><i class="mdi mdi-face-man font-size-16 align-middle me-1"></i> Gestión de Usuarios</a>
                    <?php endif; ?>

                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=tickets&a=index"><i class="mdi mdi-ticket-outline font-size-16 align-middle me-1"></i> Mis Tickets</a>
                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=seguimiento&a=consulta"><i class="mdi mdi-magnify font-size-16 align-middle me-1"></i> Buscar Ticket</a>

                    <div class="dropdown-divider mb-0"></div>
                    <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>?c=auth&a=logout"><i class="mdi mdi-logout font-size-16 align-middle me-1"></i> Cerrar Sesión</a>
                </div>
            </div>

        </div>
    </div>
</header>
