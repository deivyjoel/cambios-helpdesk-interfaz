<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../layout/sidebar.php'; ?>
    <?php include __DIR__ . '/../layout/topbar.php'; ?>

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Page Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                            <h4 class="page-title">Historial de Notificaciones</h4>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h4 class="card-title">Alertas y Actividad Reciente</h4>
                                <p class="text-muted mb-0">Revisa todas las actualizaciones de tus tickets y del sistema.</p>
                            </div>
                            <div class="card-body p-4 bg-light" id="notificaciones-container">
                                <?php if(empty($historial)): ?>
                                    <div class="text-center py-5 w-100" id="empty-state">
                                        <i class="las la-bell-slash fs-1 text-muted mb-3 opacity-50"></i>
                                        <h5 class="text-muted fw-normal">No tienes notificaciones aún</h5>
                                    </div>
                                <?php else: 
                                    // Agrupador de fechas
                                    $grouped = [];
                                    $today = date('Y-m-d');
                                    $yesterday = date('Y-m-d', strtotime('-1 day'));
                                    
                                    $meses = [
                                        '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
                                        '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
                                        '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
                                    ];

                                    foreach ($historial as $n) {
                                        $fObj = new DateTime($n['fecha_creacion']);
                                        $fStr = $fObj->format('Y-m-d');
                                        if ($fStr == $today) $groupKey = 'Hoy';
                                        elseif ($fStr == $yesterday) $groupKey = 'Ayer';
                                        else $groupKey = $fObj->format('d') . ' ' . $meses[$fObj->format('m')] . ' ' . $fObj->format('Y');
                                        
                                        $grouped[$groupKey][] = $n;
                                    }
                                    
                                    foreach($grouped as $dia => $items):
                                ?>
                                    <div class="notif-group">
                                        <h6 class="text-secondary mt-3 mb-2 group-header"><?php echo $dia; ?> <span class="badge bg-pink-subtle text-pink ms-1 rounded-pill group-count"><?php echo count($items); ?></span></h6>
                                        
                                        <?php foreach($items as $notif): 
                                            $icon = 'iconoir-bell';
                                            $colorClass = 'text-primary bg-primary-subtle';
                                            switch($notif['tipo']) {
                                                case 'success': $icon = 'iconoir-check-circle'; $colorClass = 'text-success bg-success-subtle'; break;
                                                case 'warning': $icon = 'iconoir-warning-triangle'; $colorClass = 'text-warning bg-warning-subtle'; break;
                                                case 'danger': $icon = 'iconoir-cancel'; $colorClass = 'text-danger bg-danger-subtle'; break;
                                                case 'ticket': $icon = 'iconoir-ticket'; $colorClass = 'text-info bg-info-subtle'; break;
                                            }
                                            $fecha = new DateTime($notif['fecha_creacion']);
                                        ?>
                                            <div class="card mb-2 shadow-sm border notif-item <?php echo $notif['es_leido'] ? '' : 'border-primary'; ?>">
                                                <div class="card-body p-3 d-sm-flex align-items-center">
                                                    <div class="flex-shrink-0 <?php echo $colorClass; ?> thumb-md rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="<?php echo $icon; ?> fs-4"></i>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3 mt-2 mt-sm-0">
                                                        <h6 class="my-0 text-dark fw-semibold"><?php echo htmlspecialchars($notif['titulo']); ?> <span class="text-muted fw-normal ms-2 fs-12"><?php echo $fecha->format('h:i A'); ?></span></h6>
                                                        <p class="text-muted mb-0 fs-13"><?php echo htmlspecialchars($notif['mensaje']); ?></p>
                                                    </div>
                                                    <div class="ms-auto d-flex align-items-center gap-2 mt-2 mt-sm-0 flex-shrink-0">
                                                        <a href="<?php echo htmlspecialchars($notif['url']); ?>" class="btn btn-sm btn-primary px-3 shadow-none">View</a>
                                                        <button type="button" class="btn btn-sm btn-light px-2 shadow-none text-muted btn-delete-notif" data-id="<?php echo $notif['id']; ?>" title="Eliminar alerta">
                                                            <i class="las la-trash fs-16"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Manejar el borrado lógico de notificaciones
        document.querySelectorAll('.btn-delete-notif').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const card = this.closest('.notif-item');
                
                // Petición AJAX al backend
                const formData = new FormData();
                formData.append('id', id);
                
                fetch('?c=notificaciones&a=eliminar', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const group = card.closest('.notif-group');
                        
                        // Animación suave de desaparición
                        card.style.transition = 'all 0.3s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'translateX(20px)';
                        
                        setTimeout(() => {
                            card.remove();
                            
                            // Verificar si el grupo quedó vacío
                            if (group) {
                                const remainingItems = group.querySelectorAll('.notif-item');
                                if (remainingItems.length === 0) {
                                    group.remove();
                                } else {
                                    // Actualizar el contador del grupo
                                    const countBadge = group.querySelector('.group-count');
                                    if (countBadge) {
                                        countBadge.textContent = remainingItems.length;
                                    }
                                }
                            }
                            
                            // Verificar si toda la lista quedó vacía
                            const container = document.getElementById('notificaciones-container');
                            if (container && container.querySelectorAll('.notif-item').length === 0) {
                                container.innerHTML = `
                                    <div class="text-center py-5 w-100" id="empty-state">
                                        <i class="las la-bell-slash fs-1 text-muted mb-3 opacity-50"></i>
                                        <h5 class="text-muted fw-normal">No tienes notificaciones aún</h5>
                                    </div>
                                `;
                            }
                        }, 300);
                    } else {
                        console.error('Error al intentar eliminar la notificación');
                    }
                })
                .catch(err => console.error('Error de red:', err));
            });
        });
    });
    </script>
</body>
</html>
