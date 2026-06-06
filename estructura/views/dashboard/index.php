<?php include __DIR__ . '/../layout/html.php'; ?>

<head>
    <?php $title = "Dashboard";
    include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include __DIR__ . '/../layout/topbar.php'; ?>
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>?c=dashboard"><?php echo APP_NAME; ?></a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- ═══ Contenido del Dashboard ═══ -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title mb-4">Bienvenido al Sistema</h4>
                                    <p class="text-muted">
                                        Este es el dashboard del sistema <?php echo APP_NAME; ?> con el template Minia.
                                        La estructura está organizada siguiendo el patrón MVC de m_partes.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <?php include __DIR__ . '/../layout/endbar.php'; ?>
    <!-- /Right-bar -->

    <!-- JAVASCRIPT -->
    <?php include __DIR__ . '/../layout/scripts.php'; ?>

</body>

</html>
