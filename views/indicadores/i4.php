<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
    <style>
        .table-modern thead th {
            background-color: rgba(var(--bs-success-rgb), 0.05);
            color: var(--bs-success);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            font-weight: 700;
            border-bottom: 2px solid rgba(var(--bs-success-rgb), 0.1);
        }
        .table-modern tbody tr {
            transition: all 0.2s;
        }
        .table-modern tbody tr:hover {
            background-color: rgba(var(--bs-success-rgb), 0.02) !important;
            transform: scale(1.002);
        }
        .val-badge {
            font-size: 14px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 6px;
            background-color: rgba(var(--bs-success-rgb), 0.1);
            color: var(--bs-success);
        }
        .index-col {
            color: var(--bs-secondary);
            font-size: 12px;
            font-weight: 500;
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
                            <h4 class="page-title">I4: Nivel de satisfacción</h4>
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>?c=dashboard">Inicio</a></li>
                                <li class="breadcrumb-item">Indicadores</li>
                                <li class="breadcrumb-item active">I4</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card shadow-sm border-0 overflow-hidden">
                            <div class="card-header bg-white border-bottom py-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="thumb-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="iconoir-emoji-satisfied fs-20"></i>
                                        </div>
                                        <div>
                                            <h5 class="card-title mb-0">Resultados del Indicador I4</h5>
                                            <p class="text-muted fs-12 mb-0">Nivel de satisfacción</p>
                                        </div>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3">30 Registros</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-modern table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th class="ps-4" style="width:100px;">N°</th>
                                                <th class="text-end pe-4"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $data = [
                                                '80%', '85%', '83%', '78%', '88%', '81%', '86%', '84%', '79%', '82%',
                                                '81%', '87%', '89%', '80%', '82%', '84%', '88%', '77%', '83%', '85%',
                                                '80%', '87%', '79%', '82%', '84%', '86%', '78%', '83%', '85%', '81%'
                                            ];
                                            foreach ($data as $index => $val): ?>
                                            <tr>
                                                <td class="ps-4 py-3 index-col"><?php echo $index + 1; ?></td>
                                                <td class="text-end pe-4 py-3">
                                                    <span class="val-badge"><?php echo $val; ?></span>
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

    <!-- JS Scripts -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
</body>
</html>
