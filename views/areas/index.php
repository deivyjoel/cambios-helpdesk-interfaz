<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Gestión de Áreas";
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
                            <h4 class="page-title">Estructura / Áreas y Dependencias</h4>
                            <div class="">
                                <button type="button" class="btn btn-primary btn-nueva-area">
                                    <i class="fas fa-plus me-1"></i> Nueva Área
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications -->
                <?php if (isset($_GET['success']) || isset($_GET['error'])): ?>
                <script>
                    window.addEventListener('load', function() {
                        const type = '<?php echo isset($_GET['success']) ? 'success' : 'error'; ?>';
                        const title = type === 'success' ? '¡Éxito!' : 'Error';
                        const message = '<?php echo htmlspecialchars($_GET['success'] ?? $_GET['error'] ?? ''); ?>';
                        
                        Swal.fire({
                            title: title,
                            text: message,
                            icon: type,
                            confirmButtonColor: '#3d58ea'
                        });

                        // Limpiar la URL sin recargar
                        const url = new URL(window.location);
                        url.searchParams.delete('success');
                        url.searchParams.delete('error');
                        window.history.replaceState({}, '', url);
                    });
                </script>
                <?php endif; ?>

                <!-- Areas Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Listado de Dependencias</h4>
                                <p class="text-muted mb-0">Gestione las áreas de la institución y asigne el personal correspondiente.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_areas">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Dependencia</th>
                                                <th>Responsable</th>
                                                <th>Siglas</th>
                                                <th>Estado</th>
                                                <th class="text-end">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($areas as $area): ?>
                                            <tr id="area_row_<?php echo $area['id']; ?>">
                                                <td>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($area['nombre']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($area['descripcion'] ?: 'Sin descripción'); ?></small>
                                                </td>
                                                <td class="responsable-cell">
                                                    <?php if ($area['respon_nombre']): ?>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-soft-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                                <span class="text-primary fw-bold" style="font-size: 10px;"><?php echo substr($area['respon_nombre'], 0, 1) . substr($area['respon_apellido'], 0, 1); ?></span>
                                                            </div>
                                                            <span class="fs-13 nombre-responsable"><?php echo htmlspecialchars($area['respon_nombre'] . ' ' . $area['respon_apellido']); ?></span>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-muted italic fs-12 nombre-responsable">Por asignar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><span class="badge bg-light text-secondary border"><?php echo htmlspecialchars($area['siglas']); ?></span></td>
                                                <td>
                                                    <?php if ($area['activo']): ?>
                                                        <span class="badge bg-success">Activa</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Inactiva</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-info btn-assign-area" 
                                                            data-id="<?php echo $area['id']; ?>" data-name="<?php echo htmlspecialchars($area['nombre']); ?>" title="Gestionar Personal">
                                                        <i class="las la-user-tie fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-area" 
                                                            data-area='<?php echo json_encode($area); ?>' title="Editar Meta-datos">
                                                        <i class="las la-pen fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-area" 
                                                            data-id="<?php echo $area['id']; ?>" data-name="<?php echo htmlspecialchars($area['nombre']); ?>" title="Desactivar">
                                                        <i class="las la-trash-alt fs-16"></i>
                                                    </button>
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

    <!-- Modals -->
    <?php include __DIR__ . '/form_modal.php'; ?>
    <?php include __DIR__ . '/assign_modal.php'; ?>

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    
    <!-- DataTables JS -->
    <script src="<?php echo BASE_URL; ?>assets/libs/simple-datatables/umd/simple-datatables.js"></script>
    
    <!-- Custom Page JS -->
    <script src="<?php echo BASE_URL; ?>views/areas/areas.js"></script>
</body>
</html>
