<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
    <style>
        .timeline-step {
            border-left: 2px solid #e9ecef;
            padding-left: 1.5rem;
            position: relative;
            margin-bottom: 1.5rem;
        }
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: #0dcaf0;
            border: 2px solid #fff;
        }
        .timeline-step:last-child {
            border-left: 2px solid transparent;
        }
        .public-search-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>

<body <?php echo ($layout == 'auth') ? 'class="bg-light"' : ''; ?>>
    
    <?php if ($layout == 'dashboard'): ?>
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>
        <?php include __DIR__ . '/../layout/topbar.php'; ?>
    <?php endif; ?>

    <div class="<?php echo ($layout == 'dashboard') ? 'page-wrapper' : 'container py-5'; ?>">
        <div class="<?php echo ($layout == 'dashboard') ? 'page-content' : ''; ?>">
            <div class="container-fluid">
                
                <?php if ($layout == 'auth'): ?>
                    <div class="text-center mb-5">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-dark.png" alt="logo" height="40" class="mb-3">
                        <h2>Seguimiento de Tickets de Soporte TI</h2>
                        <p class="text-muted">Ingrese su número de atención para conocer el estado actual de su solicitud.</p>
                        <a href="?c=auth" class="btn btn-sm btn-outline-primary mt-2">Volver al Inicio</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Buscador y Seguimiento de Tickets</h4>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row align-items-center mb-4">
                    <div class="col-12 mx-auto" style="max-width: 450px;">
                        <form action="<?php echo BASE_URL; ?>" method="GET" class="d-flex gap-2">
                            <input type="hidden" name="c" value="seguimiento">
                            <input type="hidden" name="a" value="consulta">
                            <input type="text" name="numero" class="form-control border-primary px-3" placeholder="Ingresar Ticket" value="<?php echo htmlspecialchars($numero); ?>" required>
                            <button type="submit" class="btn btn-primary px-4 d-flex align-items-center">
                                <i class="iconoir-search me-1"></i> Buscar
                            </button>
                        </form>
                    </div>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger shadow-sm text-center public-search-wrapper"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($ticket): ?>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h4 class="mb-3">Ticket: <span class="text-primary">#<?php echo $ticket['numero_ticket']; ?></span></h4>
                                    
                                    <div class="row mb-4">
                                        <div class="col-sm-6">
                                            <p class="text-muted mb-1 fs-12 text-uppercase">Problema Reportado</p>
                                            <h6 class="mb-3"><?php echo htmlspecialchars($ticket['asunto']); ?></h6>
                                        </div>
                                        <div class="col-sm-6 text-sm-end">
                                            <p class="text-muted mb-1 fs-12 text-uppercase">Estado General</p>
                                            <?php 
                                            // Badges simplificados de estado
                                            $estado = $ticket['estado'];
                                            if($estado == 'pendiente') echo '<span class="badge bg-warning fs-13 px-3 py-2">Recibido</span>';
                                            if($estado == 'en_proceso') echo '<span class="badge bg-info fs-13 px-3 py-2">En Revisión</span>';
                                            if($estado == 'atendido') echo '<span class="badge bg-success fs-13 px-3 py-2">Resuelto</span>';
                                            if($estado == 'cerrado') echo '<span class="badge bg-secondary fs-13 px-3 py-2">Cerrado</span>';
                                            if($estado == 'observado') echo '<span class="badge bg-danger fs-13 px-3 py-2">Con Observación</span>';
                                            ?>
                                        </div>
                                    </div>

                                    <hr>

                                    <h5 class="mb-4">Evolución de su solicitud</h5>
                                    
                                    <div class="timeline-container ps-2">
                                        <?php if(empty($movimientos)): ?>
                                            <div class="text-muted fst-italic">Su ticket acaba de ser recibido por Soporte Técnico. Aún no presenta movimientos adicionales.</div>
                                        <?php else: ?>
                                            <?php foreach ($movimientos as $mov): 
                                                $mfecha = new DateTime($mov['fecha']);
                                            ?>
                                                <div class="timeline-step">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <h6 class="mb-0 text-dark">Estatus actualizado a: <span class="text-uppercase fw-bold text-primary"><?php echo str_replace('_', ' ', $mov['estado_nuevo']); ?></span></h6>
                                                        <small class="text-muted"><?php echo $mfecha->format('d/m/Y h:i A'); ?></small>
                                                    </div>
                                                    <p class="text-muted fs-14 mb-0"><?php echo htmlspecialchars($mov['comentario'] ?: 'Actualización general del ticket por parte de la mesa de ayuda.'); ?></p>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
            
            <?php if ($layout == 'dashboard') include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorAlert = document.querySelector('.alert-danger');
            if (errorAlert) {
                // Esperar 2 segundos antes de iniciar el desvanecimiento
                setTimeout(() => {
                    errorAlert.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                    errorAlert.style.opacity = '0';
                    errorAlert.style.transform = 'translateY(-10px)';
                    
                    // Eliminar del DOM después de que termine la animación
                    setTimeout(() => {
                        errorAlert.style.display = 'none';
                    }, 800);
                }, 2000);
            }
        });
    </script>
</body>
</html>
