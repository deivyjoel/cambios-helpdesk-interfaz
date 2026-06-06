<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Detalle del Ticket";
        include __DIR__ . '/../layout/head-meta.php';
    ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
    <style>
        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: 20px;
            border-left: 2px solid #e9ecef;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -9px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #3d58ea;
        }
        .timeline-item.active::before {
            background: #3d58ea;
        }
        .action-badge {
            font-size: 10px;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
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
                            <h4 class="page-title">Detalle de Ticket: <?php echo $ticket['numero_ticket']; ?></h4>
                            <div class="">
                                <a href="?c=tickets" class="btn btn-outline-secondary">
                                    <i class="las la-arrow-left me-1"></i> Volver a la Lista
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Columna Izquierda: Información del Ticket -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title"><?php echo htmlspecialchars($ticket['asunto']); ?></h4>
                                <span class="badge" style="background-color: <?php echo $ticket['prioridad_color']; ?>;">
                                    <?php echo $ticket['prioridad_nombre']; ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($ticket['descripcion'])); ?></p>
                                
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="p-3 border rounded bg-light">
                                            <h6 class="text-uppercase fs-12 text-muted mb-1">Solicitante</h6>
                                            <p class="mb-0 fw-medium"><?php echo htmlspecialchars($ticket['solicitante_nombre'] . ' ' . $ticket['solicitante_apellido']); ?></p>
                                            <small class="text-muted"><?php echo htmlspecialchars($ticket['area_origen'] ?? 'Sin área'); ?></small>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-3 border rounded bg-light">
                                            <h6 class="text-uppercase fs-12 text-muted mb-1">Asignado a</h6>
                                            <p class="mb-0 fw-medium">
                                                <?php echo htmlspecialchars($ticket['tecnico_nombre'] ?? 'Sin asignar'); ?> <?php echo htmlspecialchars($ticket['tecnico_apellido'] ?? ''); ?>
                                            </p>
                                            <div class="d-flex flex-column mt-1">
                                                <?php if($ticket['tecnico_asignado_id']): ?>
                                                    <span class="fs-12 text-dark"><i class="las la-building me-1"></i>Área: <?php echo htmlspecialchars($ticket['tecnico_area_nombre'] ?? 'Sin Área'); ?></span>
                                                    <span class="fs-11 text-primary fw-bold text-uppercase mt-1"><i class="las la-map-marker-alt me-1"></i>Destino del Ticket: <?php echo htmlspecialchars($ticket['area_destino'] ?? 'Pendiente'); ?></span>
                                                <?php else: ?>
                                                    <small class="text-muted fw-bold text-primary"><?php echo htmlspecialchars($ticket['area_destino'] ?? 'Área Pendiente'); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="p-3 border rounded bg-light text-center">
                                            <h6 class="text-uppercase fs-12 text-muted mb-1">Estado</h6>
                                            <span class="badge bg-primary text-uppercase"><?php echo str_replace('_', ' ', $ticket['estado']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="p-3 border rounded bg-light text-center">
                                            <h6 class="text-uppercase fs-12 text-muted mb-1">Fecha Registro</h6>
                                            <p class="mb-0 fw-medium"><?php echo date('d/m/Y h:i A', strtotime($ticket['fecha_registro'])); ?></p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="p-3 border rounded bg-light text-center">
                                            <h6 class="text-uppercase fs-12 text-muted mb-1">Vence SLA</h6>
                                            <p class="mb-0 fw-medium text-danger"><?php echo date('d/m/Y h:i A', strtotime($ticket['fecha_limite_sla'])); ?></p>
                                        </div>
                                    </div>
                                    <?php if (isset($puntuacion_encuesta) && $puntuacion_encuesta): ?>
                                    <div class="col-sm-12 mt-3">
                                        <div class="p-2 border rounded bg-success-subtle border-success border-opacity-50 d-flex justify-content-center align-items-center">
                                            <h6 class="text-uppercase fs-12 text-success mb-0 me-2">Satisfacción:</h6>
                                            <div class="text-warning fs-5">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <i class="las <?php echo $i <= $puntuacion_encuesta ? 'la-star' : 'la-star text-black-50'; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Panel de Acciones (Solo para Técnicos/Admin) -->
                        <?php if ($ticket['estado'] != 'cerrado' && $ticket['estado'] != 'atendido'): ?>
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0 pt-3">
                                <h4 class="card-title mb-0"><i class="las la-tools me-2 text-primary"></i>Gestionar Ticket</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if (!$ticket['tecnico_asignado_id']): ?>
                                        <?php if ($_SESSION['user_rol'] == 'admin'): ?>
                                            <form action="?c=tickets&a=asignar" method="POST" class="m-0">
                                                <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                                                <input type="hidden" name="tecnico_id" value="<?php echo $_SESSION['user_id']; ?>">
                                                <button type="submit" class="btn btn-primary d-flex align-items-center shadow-sm">
                                                    <i class="las la-user-tag fs-18 me-1"></i> Asignarme Ticket
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <div class="alert alert-warning border-0 mb-0 py-2 w-100">
                                                <i class="las la-clock me-1"></i> Ticket en proceso de asignación.
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if ($ticket['tecnico_asignado_id'] == $_SESSION['user_id'] || $_SESSION['user_rol'] == 'admin'): ?>
                                            <button type="button" class="btn btn-success d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#resolveModal">
                                                <i class="las la-check-circle fs-18 me-1"></i> Resolver Solicitud
                                            </button>
                                            <button type="button" class="btn btn-orange text-white d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#observeModal">
                                                <i class="las la-comment-dots fs-18 me-1"></i> Observar / Pendiente
                                            </button>
                                        <?php else: ?>
                                            <div class="alert alert-light border-0 mb-0 py-2 w-100">
                                                <i class="las la-info-circle me-1"></i> Este ticket está siendo atendido por otro técnico.
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Panel Emergente: Encuesta de Satisfacción (Usuario Creador) -->
                        <?php if (in_array($ticket['estado'], ['atendido', 'cerrado']) && $_SESSION['user_id'] == $ticket['usuario_registro_id'] && !$puntuacion_encuesta): ?>
                        <div class="card shadow-sm border-0 border-success border-start border-4 mt-3 bg-success-subtle">
                            <div class="card-body d-flex justify-content-between align-items-center p-3">
                                <div>
                                    <h5 class="mb-1 text-success fw-bold"><i class="las la-star me-1"></i>¡Tu ticket ha sido resuelto!</h5>
                                    <p class="mb-0 fs-13 text-muted">Por favor, califica la atención brindada por nuestro equipo de TI.</p>
                                </div>
                                <a href="?c=encuestas&a=votar&ticket_id=<?php echo $ticket['id']; ?>" class="btn btn-success shadow-sm px-4">
                                    Calificar Servicio
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Sección de Archivos Adjuntos -->
                        <div class="card shadow-sm border-0 mt-3">
                            <div class="card-header bg-white border-bottom-0 pt-3">
                                <h4 class="card-title mb-0"><i class="las la-paperclip me-2 text-primary"></i>Archivos Adjuntos (<?php echo count($archivos); ?>)</h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($archivos)): ?>
                                    <p class="text-muted italic fs-13">No se subieron archivos adjuntos.</p>
                                <?php else: ?>
                                    <div class="row g-2">
                                        <?php foreach ($archivos as $file): ?>
                                            <?php 
                                                $ext = strtolower(pathinfo($file['nombre_archivo'], PATHINFO_EXTENSION));
                                                
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                                $isPdf = ($ext === 'pdf');
                                                $isText = in_array($ext, ['txt', 'log']);
                                                $isWord = in_array($ext, ['doc', 'docx']);
                                                $isExcel = in_array($ext, ['xls', 'xlsx']);
                                                $isPpt = in_array($ext, ['ppt', 'pptx']);
                                                $isZip = in_array($ext, ['zip', 'rar']);

                                                $icon = 'las la-file-alt text-secondary';
                                                if ($isImage) $icon = 'las la-file-image text-info';
                                                elseif ($isPdf) $icon = 'las la-file-pdf text-danger';
                                                elseif ($isWord) $icon = 'las la-file-word text-primary';
                                                elseif ($isExcel) $icon = 'las la-file-excel text-success';
                                                elseif ($isPpt) $icon = 'las la-file-powerpoint text-warning';
                                                elseif ($isZip) $icon = 'las la-file-archive text-muted';
                                                elseif ($isText) $icon = 'las la-file-code text-dark';
                                            ?>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="p-2 border rounded d-flex align-items-center bg-light">
                                                    <div class="avatar-sm bg-white border rounded d-flex align-items-center justify-content-center me-2">
                                                        <i class="<?php echo $icon; ?> fs-24"></i>
                                                    </div>
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <h6 class="fs-12 mb-0 text-truncate" title="<?php echo htmlspecialchars($file['nombre_original']); ?>">
                                                            <?php echo htmlspecialchars($file['nombre_original']); ?>
                                                        </h6>
                                                        <div class="d-flex gap-2 mt-1">
                                                            <a href="<?php echo BASE_URL . $file['ruta']; ?>" download class="fs-11 text-primary fw-bold text-decoration-none"><i class="las la-download"></i> Descargar</a>
                                                            <?php if ($isImage || $isPdf || $isText): ?>
                                                                <a href="javascript:void(0);" class="fs-11 text-info fw-bold btn-preview text-decoration-none" 
                                                                   data-url="<?php echo BASE_URL . $file['ruta']; ?>" 
                                                                   data-type="<?php echo $isImage ? 'image' : ($isPdf ? 'pdf' : 'text'); ?>"
                                                                   data-name="<?php echo htmlspecialchars($file['nombre_original']); ?>"><i class="las la-eye"></i> Ver</a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Línea de Tiempo (Trazabilidad) -->
                    <div class="col-lg-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white border-bottom-0 pt-3">
                                <h4 class="card-title mb-0"><i class="las la-history me-2 text-primary"></i>Línea de Vida del Ticket</h4>
                            </div>
                            <div class="card-body">
                                <div class="timeline-v2">
                                    <?php foreach ($movimientos as $m): ?>
                                    <div class="timeline-item <?php echo $m === reset($movimientos) ? 'active' : ''; ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-soft-primary text-primary text-uppercase fs-10 px-2"><?php echo $m['accion']; ?></span>
                                            <small class="text-muted"><i class="lar la-clock me-1"></i><?php echo date('d/m/Y h:i A', strtotime($m['fecha_movimiento'])); ?></small>
                                        </div>
                                        <div class="d-flex align-items-center mb-1 mt-2">
                                            <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo htmlspecialchars($m['avatar'] ?? 'avatar-1.jpg'); ?>" class="thumb-xs rounded-circle me-2 shadow-sm" alt="avatar" style="width: 24px; height: 24px; object-fit: cover;">
                                            <p class="mb-0 fw-bold fs-13 text-dark"><?php echo htmlspecialchars($m['nombres'] . ' ' . $m['apellidos']); ?></p>
                                        </div>
                                        <div class="p-2 bg-light border-start border-3 border-primary rounded-end fs-12 mb-3">
                                            <?php echo htmlspecialchars($m['comentario']); ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <!-- Modales para Acciones -->
    <div class="modal fade" id="resolveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="?c=tickets&a=updateStatus" method="POST">
                    <input type="hidden" name="id" value="<?php echo $ticket['id']; ?>">
                    <input type="hidden" name="estado" value="atendido">
                    <div class="modal-header">
                        <h5 class="modal-title">Resolver Ticket</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Resumen de Resolución / Solución</label>
                            <textarea name="comentario" class="form-control" rows="4" required placeholder="Describa brevemente cómo se solucionó la solicitud..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Registrar Solución</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="observeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="?c=tickets&a=updateStatus" method="POST">
                    <input type="hidden" name="id" value="<?php echo $ticket['id']; ?>">
                    <input type="hidden" name="estado" value="observado">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-white">Observar Ticket</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Motivo de Observación / Pendiente</label>
                            <textarea name="comentario" class="form-control" rows="4" required placeholder="Indique por qué el ticket quedó pendiente u observado..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning text-white">Observar Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Previsualización -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title" id="previewTitle">Vista Previa</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 text-center" id="previewBody" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            const previewBody = document.getElementById('previewBody');
            const previewTitle = document.getElementById('previewTitle');

            document.querySelectorAll('.btn-preview').forEach(btn => {
                btn.addEventListener('click', function() {
                    const url = this.getAttribute('data-url');
                    const type = this.getAttribute('data-type');
                    const name = this.getAttribute('data-name');

                    previewTitle.innerText = name;
                    previewBody.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';

                    if (type === 'image') {
                        previewBody.innerHTML = `<img src="${url}" class="img-fluid rounded" style="max-height: 80vh;">`;
                        previewBody.style.alignItems = 'center';
                    } else if (type === 'pdf') {
                        previewBody.innerHTML = `<iframe src="${url}" width="100%" height="600px" style="border: none;"></iframe>`;
                        previewBody.style.alignItems = 'center';
                    } else if (type === 'text') {
                        previewBody.style.alignItems = 'flex-start';
                        fetch(url)
                            .then(response => response.text())
                            .then(text => {
                                // Escapar HTML básico
                                const escapedText = text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
                                previewBody.innerHTML = `<pre class="text-start bg-dark text-light p-3 m-0 rounded w-100" style="max-height: 600px; overflow: auto; font-size: 13px; font-family: monospace;">${escapedText}</pre>`;
                            })
                            .catch(err => {
                                previewBody.innerHTML = '<div class="alert alert-danger m-3">No se pudo cargar el contenido del archivo de texto.</div>';
                            });
                    }

                    previewModal.show();
                });
            });
        });
    </script>
</body>
</html>

