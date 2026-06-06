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
                            <h4 class="page-title">Resultados de Satisfacción del Usuario</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 bg-primary text-white">
                            <div class="card-body text-center p-4">
                                <h6 class="text-uppercase mb-2 text-white-50">Promedio General</h6>
                                <h1 class="display-3 fw-bold mb-0"><?php echo $promedio; ?></h1>
                                <div class="text-warning fs-4">
                                    <?php 
                                    $stars = round($promedio);
                                    for($i=1; $i<=5; $i++) {
                                        echo ($i <= $stars) ? '<i class="las la-star"></i>' : '<i class="lar la-star"></i>';
                                    }
                                    ?>
                                </div>
                                <p class="mt-2 mb-0">Basado en <?php echo count($encuestas); ?> encuestas</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0 pt-3">
                                <h4 class="card-title">Listado Detallado de Valoraciones</h4>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table class="table mb-0">
                                    <thead class="bg-light text-muted fw-normal">
                                        <tr>
                                            <th>Ticket</th>
                                            <th>Usuario</th>
                                            <th class="text-center">Calificación</th>
                                            <th>Comentario</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($encuestas)): ?>
                                            <tr><td colspan="5" class="text-center p-4">Aún no se han recibido calificaciones.</td></tr>
                                        <?php else: ?>
                                            <?php foreach($encuestas as $e): ?>
                                                <tr>
                                                    <td><a href="?c=tickets&a=ver&id=<?php echo $e['ticket_id']; ?>" class="fw-bold text-primary">#<?php echo htmlspecialchars($e['numero_ticket']); ?></a></td>
                                                    <td><?php echo htmlspecialchars($e['usuario_n'] . ' ' . $e['usuario_a']); ?></td>
                                                    <td class="text-center">
                                                        <span class="badge bg-warning text-dark px-2">
                                                            <?php echo $e['puntuacion']; ?> <i class="las la-star"></i>
                                                        </span>
                                                    </td>
                                                    <td class="text-wrap" style="max-width: 250px;">
                                                        <small class="text-muted fst-italic"><?php echo htmlspecialchars($e['comentario'] ?: 'Sin comentarios'); ?></small>
                                                    </td>
                                                    <td><small><?php echo date('d/m/Y h:i A', strtotime($e['fecha_registro'])); ?></small></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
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
