<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Iniciar Sesión";
        include __DIR__ . '/../layout/head-meta.php';
        include __DIR__ . '/../layout/head-css.php'; 
    ?>
</head>

<style>
    body.auth-page {
        background: linear-gradient(135deg, #1a1f3c 0%, #11142b 100%);
        background-attachment: fixed;
    }
    .auth-card {
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important;
        overflow: hidden; 
        background-color: #fff;
        -webkit-backface-visibility: hidden; /* Suaviza bordes en algunos navegadores */
        backface-visibility: hidden;
    }
    .auth-header-box {
        background: #1e2348; /* Color sólido oscuro para cubrir el blanco de la tarjeta */
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
</style>

<body class="auth-page">
    <div class="container-xxl">
        <div class="row vh-100 d-flex justify-content-center">
            <div class="col-12 align-self-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 mx-auto">
                            <div class="card auth-card">
                                <div class="card-body p-0 auth-header-box">
                                    <div class="text-center p-4">
                                        <a href="<?php echo BASE_URL; ?>" class="logo logo-admin">
                                            <img src="<?php echo BASE_URL; ?>assets/images/logo-sm.png" height="50" alt="logo" class="auth-logo">
                                        </a>
                                        <h4 class="mt-3 mb-1 fw-semibold text-white fs-18"><?php echo (defined('APP_NAME') ? APP_NAME : 'Mesa de Partes'); ?></h4>
                                        <p class="text-muted fw-medium mb-0"><?php echo (defined('APP_INSTITUTION') ? APP_INSTITUTION : 'Ministerio Público'); ?> — <?php echo (defined('APP_SUBTITLE') ? APP_SUBTITLE : 'Fiscalía de la Nación'); ?></p>
                                    </div>
                                </div>
                                <div class="card-body pt-4">
                                    <?php /* Alertas movidas a SweetAlert al final del archivo */ ?>

                                    <form class="my-4" action="<?php echo BASE_URL; ?>?c=auth&a=process_login" method="POST">
                                        <div class="form-group mb-3">
                                            <label class="form-label" for="login">Usuario o Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="iconoir-user"></i></span>
                                                <input type="text" class="form-control" id="login" name="login" placeholder="Ingrese usuario o email" required autofocus>
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label" for="password">Contraseña</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="iconoir-lock"></i></span>
                                                <input type="password" class="form-control" name="password" id="password" placeholder="Ingrese contraseña" required>
                                            </div>
                                        </div>
                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid mt-3">
                                                    <button class="btn btn-primary" type="submit">
                                                        Iniciar Sesión <i class="fas fa-sign-in-alt ms-1"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="text-center mb-2">
                                        <p class="text-muted fs-12">
                                            <i class="iconoir-lock me-1"></i> Acceso exclusivo para personal autorizado
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center text-white-50 mt-3">
                                <p class="mb-0 fs-12">&copy; <?php echo date('Y'); ?> <?php echo (defined('APP_INSTITUTION') ? APP_INSTITUTION : 'Ministerio Público'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    
    <?php if (isset($error) && $error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: '¡Acceso Denegado!',
            text: '<?php echo $error; ?>',
            confirmButtonColor: '#4a56e2',
            background: '#fff',
            customClass: {
                popup: 'shadow-lg'
            }
        }).then(() => {
            // Limpiar la URL para evitar que la alerta se repita al recargar
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    </script>
    <?php endif; ?>

    <?php if (isset($success) && $success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Completado!',
            text: '<?php echo $success; ?>',
            timer: 3000,
            showConfirmButton: false,
            timerProgressBar: true
        }).then(() => {
            // Limpiar la URL
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    </script>
    <?php endif; ?>
</body>
</html>
