<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Bandeja de Tickets";
        include __DIR__ . '/../layout/head-meta.php';
    ?>
    <!-- DataTables CSS -->
    <link href="<?php echo BASE_URL; ?>assets/libs/simple-datatables/style.css" rel="stylesheet" type="text/css" />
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
                            <h4 class="page-title">Gestión de Solicitudes - <?php echo strtoupper($_SESSION['user_rol']); ?></h4>
                            <div class="">
                                <a href="?c=tickets&a=nuevo" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Nuevo Ticket
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ═══════ BANNER DE ENCUESTAS PENDIENTES ═══════ -->
                <?php if (isset($encuestasPendientes) && count($encuestasPendientes) > 0): ?>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="alert alert-warning border-0 border-start border-warning border-4 shadow-sm py-3 mb-0" role="alert">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="iconoir-star-solid fs-1 text-warning me-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="alert-heading fw-bold mb-1 mt-0">¡Tu opinión nos ayuda a mejorar!</h5>
                                    <p class="mb-0 text-dark">
                                        Tienes <strong><?php echo count($encuestasPendientes); ?></strong> solicitud(es) esperando calificación. Por favor ayudanos a medir nuestra calidad.
                                    </p>
                                </div>
                                <div class="flex-shrink-0 ms-3">
                                    <a href="?c=encuestas&a=votar&ticket_id=<?php echo $encuestasPendientes[0]['id']; ?>" class="btn btn-warning fw-medium shadow-sm">
                                        Calificar #<?php echo htmlspecialchars($encuestasPendientes[0]['numero_ticket']); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Main Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?php echo $_SESSION['user_rol'] === 'admin' ? 'Bandeja de Despacho (Dispatcher)' : 'Mis Asignaciones / Tickets'; ?></h4>
                                <p class="text-muted mb-0">Seguimiento de incidentes y solicitudes de TI.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_tickets">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tickets</th>
                                                <th>Solicitante</th>
                                                <th>Área Destino</th>
                                                <th>Técnico Asignado</th>
                                                <th>Estado</th>
                                                <th>Prioridad</th>
                                                <th class="text-end">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($tickets as $t): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-primary"><?php echo $t['numero_ticket']; ?></span>
                                                    <small class="text-muted fs-11 ms-1"><?php echo date('d/m/Y h:i A', strtotime($t['fecha_registro'])); ?></small><br>
                                                    <span class="fw-medium text-dark d-block"><?php echo htmlspecialchars($t['asunto']); ?></span>
                                                    <small class="text-muted"><?php echo htmlspecialchars($t['categoria_nombre']); ?></small>
                                                </td>
                                                <td>
                                                    <span class="fs-13 d-block"><?php echo htmlspecialchars($t['solicitante_nombre'] . ' ' . $t['solicitante_apellido']); ?></span>
                                                    <small class="text-muted"><?php echo htmlspecialchars($t['area_origen']); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-info"><?php echo htmlspecialchars($t['area_destino']); ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($t['tecnico_asignado_id']): ?>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-xs bg-soft-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 25px; height: 25px;">
                                                                <i class="las la-user-check text-success"></i>
                                                            </div>
                                                            <span class="fs-13"><?php echo htmlspecialchars($t['tecnico_nombre'] . ' ' . $t['tecnico_apellido'] ?? 'Asignado'); ?></span>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-danger italic fs-12"><i class="las la-exclamation-triangle me-1"></i>Sin asignar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $statusBadge = [
                                                            'pendiente'  => 'bg-soft-warning text-warning',
                                                            'en_proceso' => 'bg-soft-primary text-primary',
                                                            'atendido'   => 'bg-soft-success text-success',
                                                            'observado'  => 'bg-soft-danger text-danger',
                                                            'cerrado'    => 'bg-soft-dark text-dark'
                                                        ];
                                                        $class = $statusBadge[$t['estado']] ?? 'bg-soft-secondary';
                                                    ?>
                                                    <span class="badge <?php echo $class; ?> text-uppercase"><?php echo str_replace('_', ' ', $t['estado']); ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge" style="background-color: <?php echo $t['prioridad_color']; ?>20; color: <?php echo $t['prioridad_color']; ?>; border: 1px solid <?php echo $t['prioridad_color']; ?>;">
                                                        <?php echo $t['prioridad_nombre']; ?>
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <?php if ($_SESSION['user_rol'] === 'admin' && !$t['tecnico_asignado_id']): ?>
                                                        <button type="button" class="btn btn-sm btn-soft-danger btn-asignar" 
                                                                data-id="<?php echo $t['id']; ?>" 
                                                                data-num="<?php echo $t['numero_ticket']; ?>" 
                                                                data-area-id="<?php echo $t['area_destino_id']; ?>"
                                                                title="Derivar a Técnico">
                                                            <i class="las la-share fs-16"></i> Derivar
                                                        </button>
                                                    <?php endif; ?>
                                                    <a href="?c=tickets&a=ver&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                                        <i class="las la-eye fs-16"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <!-- Modal de Asignación (Solo para Admin) -->
    <?php if ($_SESSION['user_rol'] === 'admin'): ?>
    <div class="modal fade" id="modalAsignar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="?c=tickets&a=asignar" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Derivar Ticket: <span id="num_ticket_modal" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="ticket_id" id="ticket_id_modal">
                        <div class="mb-3">
                            <label class="form-label">Seleccione el técnico especialista</label>
                            <select class="form-select" name="tecnico_id" id="tecnico_id_select" required>
                                <option value="">--- Seleccionar Técnico ---</option>
                                <?php foreach ($tecnicos as $tec): ?>
                                    <option value="<?php echo $tec['id']; ?>" data-area-id="<?php echo $tec['area_id']; ?>">
                                        <?php echo htmlspecialchars($tec['nombres'] . ' ' . $tec['apellidos']); ?> 
                                        [<?php echo htmlspecialchars($tec['area_siglas'] ?? 'Sin Área'); ?>]
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="alert alert-info py-2 fs-12">
                            <i class="las la-info-circle me-1"></i> Al asignar el ticket, el estado cambiará automáticamente a <strong>En Proceso</strong>.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Confirmar Derivación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    
    <!-- DataTables JS -->
    <script src="<?php echo BASE_URL; ?>assets/libs/simple-datatables/umd/simple-datatables.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new simpleDatatables.DataTable("#datatable_tickets", {
                searchable: true,
                fixedHeight: false,
                labels: {
                    placeholder: "Buscar tickets...",
                    perPage: "registros por página",
                    noRows: "No hay tickets registrados",
                    info: "Mostrando {start} a {end} de {rows} registros",
                }
            });

            // Lógica para abrir el modal de asignación (Solo si el modal existe / es Admin)
            const modalEl = document.getElementById('modalAsignar');
            if (modalEl) {
                const modalAsignar = new bootstrap.Modal(modalEl);
                const tecnicoSelect = document.getElementById('tecnico_id_select');

                document.querySelectorAll('.btn-asignar').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const ticketId = this.dataset.id;
                        const ticketNum = this.dataset.num;
                        const areaDestinoId = this.dataset.areaId;

                        document.getElementById('ticket_id_modal').value = ticketId;
                        document.getElementById('num_ticket_modal').innerText = ticketNum;
                        
                        // Resetear select
                        tecnicoSelect.value = "";

                        // Resaltar técnicos del área destino
                        Array.from(tecnicoSelect.options).forEach(option => {
                            if (option.value === "") return;
                            
                            const techAreaId = option.dataset.areaId;
                            if (techAreaId == areaDestinoId) {
                                option.style.fontWeight = "bold";
                                option.style.backgroundColor = "#e8f0fe";
                                option.text = option.text.replace(" *", "") + " *"; // Marca visual
                            } else {
                                option.style.fontWeight = "normal";
                                option.style.backgroundColor = "";
                                option.text = option.text.replace(" *", "");
                            }
                        });

                        modalAsignar.show();
                    });
                });
            }
        });
    </script>
</body>
</html>
