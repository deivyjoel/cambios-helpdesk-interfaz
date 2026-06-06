<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Gestión de Usuarios";
        include __DIR__ . '/../layout/head-meta.php';
    ?>
    <!-- DataTables CSS -->
    <link href="<?php echo BASE_URL; ?>assets/libs/simple-datatables/style.css" rel="stylesheet" type="text/css" />
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
</head>

<body class="datatable-page">
    <?php include __DIR__ . '/../layout/sidebar.php'; ?>
    <?php include __DIR__ . '/../layout/topbar.php'; ?>

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Page Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                            <h4 class="page-title">Personal / Usuarios</h4>
                            <div class="">
                                <button type="button" class="btn btn-primary btn-nuevo-usuario">
                                    <i class="fas fa-plus me-1"></i> Nuevo Usuario
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications via JS (SweetAlert2) -->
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

                        // Limpiar la URL sin recargar para evitar que el mensaje se repita al refrescar
                        const url = new URL(window.location);
                        url.searchParams.delete('success');
                        url.searchParams.delete('error');
                        window.history.replaceState({}, '', url);
                    });
                </script>
                <?php endif; ?>

                <!-- Usuarios Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Listado de Usuarios Registrados</h4>
                                <p class="text-muted mb-0">Gestione el personal administrativo y técnico del sistema.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_usuarios">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nombre Completo</th>
                                                <th>Área</th>
                                                <th>Rol</th>
                                                <th>Estado</th>
                                                <th class="text-end">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($usuarios as $user): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo BASE_URL; ?>assets/images/users/<?php echo htmlspecialchars($user['avatar'] ?? 'avatar-1.jpg'); ?>" alt="" class="thumb-sm rounded-circle me-2">
                                                        <div>
                                                            <div class="fw-medium"><?php echo htmlspecialchars($user['nombres'] . ' ' . $user['apellidos']); ?></div>
                                                            <div class="text-muted fs-12"><?php echo htmlspecialchars($user['email']); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-medium text-primary"><?php echo htmlspecialchars($user['area_nombre'] ?? 'Sin área'); ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-primary text-primary p-1 px-2">
                                                        <?php echo htmlspecialchars($user['rol_nombre']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($user['activo']): ?>
                                                        <span class="badge bg-success">Activo</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Inactivo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-user" 
                                                            data-user='<?php echo json_encode($user); ?>' title="Editar">
                                                        <i class="las la-pen fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-user" 
                                                            data-id="<?php echo $user['id']; ?>" data-name="<?php echo htmlspecialchars($user['username']); ?>" title="Desactivar">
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
    <script src="<?php echo BASE_URL; ?>views/usuarios/usuarios.js"></script>
</body>
</html>
