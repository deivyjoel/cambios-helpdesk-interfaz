<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Gestión de Prioridades";
        include __DIR__ . '/../layout/head-meta.php';
    ?>
    <!-- DataTables CSS -->
    <link href="<?php echo BASE_URL; ?>assets/libs/simple-datatables/style.css" rel="stylesheet" type="text/css" />
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
    <style>
        .color-preview {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            display: inline-block;
            vertical-align: middle;
            border: 1px solid #dee2e6;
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
                            <h4 class="page-title">Configuración / Prioridades de Atención</h4>
                            <div class="">
                                <button type="button" class="btn btn-primary btn-nueva-prioridad">
                                    <i class="fas fa-plus me-1"></i> Nueva Prioridad
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priorities Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Matriz de Prioridades y SLA</h4>
                                <p class="text-muted mb-0">Gestione los niveles de importancia y los tiempos de respuesta exigidos.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_prioridades">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Orden</th>
                                                <th>Nivel de Prioridad</th>
                                                <th>Color Distintivo</th>
                                                <th>SLA (Horas)</th>
                                                <th class="text-end">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($prioridades as $p): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-dark border"><?php echo $p['orden']; ?></span></td>
                                                <td>
                                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($p['nombre']); ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="color-preview me-2" style="background-color: <?php echo $p['color']; ?>;"></span>
                                                        <small class="text-muted font-monospace"><?php echo strtoupper($p['color']); ?></small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border">
                                                        <i class="lar la-clock me-1"></i><?php echo $p['sla_horas']; ?> horas
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-prioridad" 
                                                            data-prioridad='<?php echo json_encode($p); ?>' title="Editar">
                                                        <i class="las la-pen fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-prioridad" 
                                                            data-id="<?php echo $p['id']; ?>" data-name="<?php echo htmlspecialchars($p['nombre']); ?>" title="Eliminar">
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
    <script src="<?php echo BASE_URL; ?>views/prioridades/prioridades.js"></script>
</body>
</html>
