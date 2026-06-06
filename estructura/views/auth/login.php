<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Iniciar Sesión | <?php echo APP_NAME; ?> - <?php echo APP_INSTITUTION; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Sistema de Mesa de Ayuda TI" name="description" />
    <meta content="Ministerio Público" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>assets/images/favicon.ico">

    <!-- preloader css -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/preloader.min.css" type="text/css" />
    <!-- Bootstrap Css -->
    <link href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?php echo BASE_URL; ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css -->
    <link href="<?php echo BASE_URL; ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body>

    <div class="auth-page">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-xxl-3 col-lg-4 col-md-5">
                    <div class="auth-full-page-content d-flex p-sm-5 p-4">
                        <div class="w-100">
                            <div class="d-flex flex-column h-100">
                                <div class="mb-4 mb-md-5 text-center">
                                    <a href="<?php echo BASE_URL; ?>" class="d-block auth-logo">
                                        <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.svg" alt="" height="28">
                                        <span class="logo-txt"><?php echo APP_NAME; ?></span>
                                    </a>
                                </div>
                                <div class="auth-content my-auto">
                                    <div class="text-center">
                                        <h5 class="mb-0">Bienvenido</h5>
                                        <p class="text-muted mt-2">Inicie sesión para continuar.</p>
                                    </div>

                                    <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php echo htmlspecialchars($error); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                                    </div>
                                    <?php endif; ?>

                                    <form class="mt-4 pt-2" action="<?php echo BASE_URL; ?>?c=auth&a=login" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Correo Electrónico</label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Ingrese su correo" required
                                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex align-items-start">
                                                <div class="flex-grow-1">
                                                    <label class="form-label" for="password">Contraseña</label>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="">
                                                        <a href="<?php echo BASE_URL; ?>?c=auth&a=recoverpw" class="text-muted">¿Olvidó su contraseña?</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" aria-label="Contraseña" required>
                                                <button class="btn btn-light shadow-none ms-0" type="button" id="password-addon">
                                                    <i class="mdi mdi-eye-outline"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="remember-check">
                                                    <label class="form-check-label" for="remember-check">
                                                        Recordarme
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">Iniciar Sesión</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="mt-4 mt-md-5 text-center">
                                    <p class="mb-0">© <script>document.write(new Date().getFullYear())</script> <?php echo APP_NAME; ?> — <?php echo APP_INSTITUTION; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end auth full page content -->
                </div>
                <!-- end col -->
                <div class="col-xxl-9 col-lg-8 col-md-7">
                    <div class="auth-bg pt-md-5 p-4 d-flex">
                        <div class="bg-overlay bg-primary"></div>
                        <ul class="bg-bubbles">
                            <li></li><li></li><li></li><li></li><li></li>
                            <li></li><li></li><li></li><li></li><li></li>
                        </ul>
                        <!-- end bubble effect -->
                        <div class="row justify-content-center align-items-center">
                            <div class="col-xl-7">
                                <div class="p-0 p-sm-4 px-xl-0">
                                    <div id="reviewcarouselIndicators" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-indicators carousel-indicators-rounded justify-content-start ms-0 mb-0">
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                        </div>
                                        <!-- end indicators -->
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>
                                                    <h4 class="mt-4 fw-medium lh-base text-white">
                                                        "Sistema de gestión de tickets para soporte técnico del Ministerio Público."
                                                    </h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white"><?php echo APP_NAME; ?></h5>
                                                                <p class="mb-0 text-white-50"><?php echo APP_INSTITUTION; ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="carousel-item">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>
                                                    <h4 class="mt-4 fw-medium lh-base text-white">
                                                        "Registre, asigne y haga seguimiento de sus solicitudes de soporte técnico."
                                                    </h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white">Soporte TI</h5>
                                                                <p class="mb-0 text-white-50"><?php echo APP_SUBTITLE; ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="carousel-item">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>
                                                    <h4 class="mt-4 fw-medium lh-base text-white">
                                                        "Indicadores de gestión en tiempo real para la toma de decisiones."
                                                    </h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white">Indicadores KPI</h5>
                                                                <p class="mb-0 text-white-50">Gestión basada en datos</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end carousel-inner -->
                                    </div>
                                    <!-- end review carousel -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container fluid -->
    </div>

    <!-- JAVASCRIPT -->
    <script src="<?php echo BASE_URL; ?>assets/libs/jquery/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/node-waves/waves.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/feather-icons/feather.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/libs/pace-js/pace.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/js/pages/pass-addon.init.js"></script>

</body>

</html>
