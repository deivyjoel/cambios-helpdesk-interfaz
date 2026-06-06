<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Gestión de Categorías";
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
                            <h4 class="page-title">Clasificación / Categorías</h4>
                            <div class="">
                                <button type="button" class="btn btn-primary btn-nueva-categoria">
                                    <i class="fas fa-plus me-1"></i> Nueva Categoría
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Categories Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Listado de Categorías de Tickets</h4>
                                <p class="text-muted mb-0">Defina los tipos de solicitudes y su vinculación con las áreas resolutoras.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_categorias">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Categoría / Trámite</th>
                                                <th>Nivel</th>
                                                <th>Área Resolutora</th>
                                                <th>SLA (Horas)</th>
                                                <th class="text-end">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($categorias as $cat): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-medium text-dark"><?php echo htmlspecialchars($cat['nombre']); ?></span>
                                                    <?php if ($cat['padre_nombre']): ?>
                                                        <br><small class="text-muted"><i class="las la-level-up-alt"></i> Sub de: <?php echo htmlspecialchars($cat['padre_nombre']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($cat['parent_id']): ?>
                                                        <span class="badge bg-soft-secondary">Subcategoría</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-soft-dark">Categoría Principal</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($cat['area_nombre']): ?>
                                                        <span class="text-primary fw-bold"><?php echo htmlspecialchars($cat['area_nombre']); ?></span> 
                                                    <?php else: ?>
                                                        <span class="text-muted fs-12 italic">No asignada</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><i class="lar la-clock me-1"></i><?php echo $cat['sla_horas']; ?>h</td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-categoria" 
                                                            data-categoria='<?php echo json_encode($cat); ?>' title="Editar">
                                                        <i class="las la-pen fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-categoria" 
                                                            data-id="<?php echo $cat['id']; ?>" data-name="<?php echo htmlspecialchars($cat['nombre']); ?>" title="Eliminar">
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

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    
    <!-- DataTables JS -->
    <script src="<?php echo BASE_URL; ?>assets/libs/simple-datatables/umd/simple-datatables.js"></script>
    
    <!-- Custom Page JS -->
    <script src="<?php echo BASE_URL; ?>views/categorias/categorias.js"></script>
</body>
</html>
