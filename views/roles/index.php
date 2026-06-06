<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Gestión de Roles";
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
                            <h4 class="page-title">Configuración / Roles del Sistema</h4>
                            <div class="">
                                <button type="button" class="btn btn-primary btn-nuevo-rol">
                                    <i class="fas fa-plus me-1"></i> Nuevo Rol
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

                <!-- Roles Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Perfiles y Niveles de Acceso</h4>
                                <p class="text-muted mb-0">Defina los roles que determinan los permisos de los usuarios en el sistema.</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" id="datatable_roles">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nombre del Rol</th>
                                                <th>Slug (Interno)</th>
                                                <th>Descripción</th>
                                                <th>Estado</th>
                                                <th class="text-end">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($roles as $role): ?>
                                            <tr>
                                                <td><span class="fw-medium text-dark"><?php echo htmlspecialchars($role['nombre']); ?></span></td>
                                                <td><code><?php echo htmlspecialchars($role['slug']); ?></code></td>
                                                <td><small class="text-muted"><?php echo htmlspecialchars($role['descripcion'] ?: 'Sin descripción'); ?></small></td>
                                                <td>
                                                    <?php if ($role['activo']): ?>
                                                        <span class="badge bg-success">Activo</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Inactivo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-info btn-assign-users" 
                                                            data-id="<?php echo $role['id']; ?>" data-name="<?php echo htmlspecialchars($role['nombre']); ?>" title="Gestionar Usuarios">
                                                        <i class="las la-users fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-role" 
                                                            data-role='<?php echo json_encode($role); ?>' title="Editar">
                                                        <i class="las la-pen fs-16"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-role" 
                                                            data-id="<?php echo $role['id']; ?>" data-name="<?php echo htmlspecialchars($role['nombre']); ?>" title="Desactivar">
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
    <script src="<?php echo BASE_URL; ?>views/roles/roles.js"></script>
</body>
</html>
