<?php
// Obtener datos del usuario en sesión
$user_nombre = isset($_SESSION['user_nombres']) ? $_SESSION['user_nombres'] : 'Usuario';
$user_apellido = isset($_SESSION['user_apellidos']) ? $_SESSION['user_apellidos'] : '';
$user_rol = isset($_SESSION['user_rol']) ? $_SESSION['user_rol'] : '';
$user_area = isset($_SESSION['user_area_nombre']) ? $_SESSION['user_area_nombre'] : '';

    $user_avatar = isset($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'avatar-1.jpg';
    
    // Formatear rol para mostrar
    $rol_display = isset($_SESSION['user_rol_nombre']) ? $_SESSION['user_rol_nombre'] : 'Usuario';
    ?>
    <div class="topbar d-print-none">
        <div class="container-fluid">
            <nav class="topbar-custom d-flex justify-content-between" id="topbar-custom">
                <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                    <li>
                        <button class="nav-link mobile-menu-btn nav-icon" id="togglemenu">
                            <i class="iconoir-menu"></i>
                        </button>
                    </li>
                    <li class="mx-2 welcome-text">
                        <h5 class="mb-0 fw-semibold text-truncate">Bienvenido, <?php echo htmlspecialchars($user_nombre); ?>!</h5>
                        <h6 class="mb-0 fw-normal text-muted text-truncate fs-14"><?php echo htmlspecialchars($user_area); ?></h6>
                    </li>
                </ul>
                <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
    
                    <li class="topbar-item">
                        <a class="nav-link nav-icon" href="javascript:void(0);" id="light-dark-mode">
                            <i class="iconoir-half-moon dark-mode"></i>
                            <i class="iconoir-sun-light light-mode"></i>
                        </a>
                    </li>
    
                    <!-- Notifications -->
                    <li class="dropdown topbar-item">
                        <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" data-bs-offset="0,19" id="btn-notifications">
                            <i class="iconoir-bell"></i>
                            <span class="alert-badge d-none" id="notif-badge"></span>
                        </a>
                        <div class="dropdown-menu stop dropdown-menu-end dropdown-lg py-0">
                            <h6 class="dropdown-item-text font-15 m-0 py-3 d-flex align-items-center justify-content-between border-bottom">
                                Notificaciones <a href="?c=notificaciones" class="text-primary text-decoration-none fs-13">Ver todas</a>
                            </h6>
                            <div class="ms-0" style="max-height:230px;" data-simplebar id="notif-list">
                                <a href="#" class="dropdown-item py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 bg-secondary-subtle text-secondary thumb-md rounded-circle">
                                            <div class="spinner-border spinner-border-sm" role="status"></div>
                                        </div>
                                        <div class="flex-grow-1 ms-2 text-truncate">
                                            <h6 class="my-0 fw-normal text-dark fs-13">Cargando...</h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
    
                    <!-- User Profile -->
                    <li class="dropdown topbar-item">
                        <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" data-bs-offset="0,19">
                            <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $user_avatar; ?>" alt="perfil" class="thumb-md rounded-circle">
                        </a>
                        <div class="dropdown-menu dropdown-menu-end py-0">
                            <div class="d-flex align-items-center dropdown-item py-2 bg-secondary-subtle">
                                <div class="flex-shrink-0">
                                    <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo $user_avatar; ?>" alt="perfil" class="thumb-md rounded-circle">
                                </div>
                            <div class="flex-grow-1 ms-2 text-truncate align-self-center">
                                <h6 class="my-0 fw-medium text-dark fs-13"><?php echo htmlspecialchars($user_nombre . ' ' . $user_apellido); ?></h6>
                                <small class="text-muted mb-0"><?php echo $rol_display; ?></small>
                            </div>
                        </div>
                        <div class="dropdown-divider mt-0"></div>
                        <small class="text-muted px-2 pb-1 d-block">Acceso Rápido</small>
                        
                        <?php if ($user_rol === 'admin'): ?>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=usuarios&a=index"><i class="las la-users-cog fs-18 me-1 align-text-bottom"></i> Gestión de Usuarios</a>
                        <?php endif; ?>

                        <?php if (in_array($user_rol, ['admin', 'tecnico'])): ?>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=encuestas&a=resultados"><i class="las la-chart-pie fs-18 me-1 align-text-bottom"></i> Resultados Encuestas</a>
                        <?php endif; ?>

                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=tickets&a=index"><i class="las la-list fs-18 me-1 align-text-bottom"></i> Mis Tickets</a>
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>?c=seguimiento&a=consulta"><i class="las la-search fs-18 me-1 align-text-bottom"></i> Buscar Ticket</a>
                        
                        <div class="dropdown-divider mb-0"></div>
                        <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>?c=auth&a=logout"><i class="las la-power-off fs-18 me-1 align-text-bottom"></i> Cerrar Sesión</a>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    function fetchNotifications() {
        fetch('?c=notificaciones&a=getRecientes')
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('notif-badge');
                if (data.badge && data.badge !== '') {
                    badge.textContent = data.badge;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }

                const list = document.getElementById('notif-list');
                list.innerHTML = '';

                if (data.notificaciones && data.notificaciones.length > 0) {
                    data.notificaciones.forEach(n => {
                        // Selección icono según tipo
                        let icon = 'iconoir-bell';
                        let colorClass = 'text-primary bg-primary-subtle';
                        switch(n.tipo) {
                            case 'success': icon = 'iconoir-check-circle'; colorClass = 'text-success bg-success-subtle'; break;
                            case 'warning': icon = 'iconoir-warning-triangle'; colorClass = 'text-warning bg-warning-subtle'; break;
                            case 'danger': icon = 'iconoir-cancel'; colorClass = 'text-danger bg-danger-subtle'; break;
                            case 'ticket': icon = 'iconoir-ticket'; colorClass = 'text-info bg-info-subtle'; break;
                        }

                        // Formato fecha simple
                        const fecha = new Date(n.fecha_creacion);
                        const strFecha = fecha.toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit', hour12: true});

                        list.innerHTML += `
                            <a href="${n.url}" class="dropdown-item py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 ${colorClass} thumb-md rounded-circle">
                                        <i class="${icon} fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-2 text-truncate">
                                        <h6 class="my-0 fw-normal text-dark fs-13">${n.titulo}</h6>
                                        <small class="text-muted mb-0">${n.mensaje}</small>
                                        <br><small class="text-muted" style="font-size: 10px;">${strFecha}</small>
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                } else {
                    list.innerHTML = `
                        <a href="#" class="dropdown-item py-3 text-center">
                            <span class="text-muted">No hay notificaciones nuevas</span>
                        </a>
                    `;
                }
            })
            .catch(err => console.error("Error cargando notificaciones", err));
    }

    // Inicial carga
    fetchNotifications();

    // Resetear al click de la campana (Estilo YouTube)
    const btnBell = document.getElementById('btn-notifications');
    if(btnBell) {
        btnBell.addEventListener('click', function() {
            // Ocultar la insignia inmediatamente para feedback de usuario
            const badge = document.getElementById('notif-badge');
            if(!badge.classList.contains('d-none')) {
                badge.classList.add('d-none');
                
                // Manda background request a marcar todo leido
                fetch('?c=notificaciones&a=marcarTodasLeidas');
            }
        });
    }

});
</script>
