<meta charset="utf-8" />
<title><?php echo isset($title) ? $title : 'Dashboard'; ?> | <?php echo APP_NAME; ?> - <?php echo APP_INSTITUTION; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta content="Sistema de Mesa de Ayuda TI del Ministerio Público - Fiscalía de la Nación" name="description" />
<meta content="Ministerio Público" name="author" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />

<!-- App favicon -->
<link rel="shortcut icon" href="<?php echo BASE_URL; ?>assets/images/favicon.ico">

<script>
    // Inyectar tema antes de renderizar para evitar parpadeo
    (function() {
        const theme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', theme);
    })();
</script>
