<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Nuevo Ticket";
        include __DIR__ . '/../layout/head-meta.php';
    ?>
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
                            <h4 class="page-title">Soporte / Registrar Nuevo Ticket</h4>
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

                        const url = new URL(window.location);
                        url.searchParams.delete('success');
                        url.searchParams.delete('error');
                        window.history.replaceState({}, '', url);
                    });
                </script>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Formulario de registro</h4>
                                <p class="text-muted mb-0">Complete los detalles de su solicitud para una atención rápida.</p>
                            </div>
                            <div class="card-body">
                                <form action="?c=tickets&a=save" method="POST" enctype="multipart/form-data" id="form_ticket">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="tipo">Tipo de Solicitud</label>
                                            <select class="form-select" name="tipo" id="tipo" required>
                                                <option value="incidente">Incidente (Falla)</option>
                                                <option value="solicitud">Solicitud (Nuevo servicio)</option>
                                                <option value="tramite">Trámite Administrativo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="prioridad_id">Prioridad Esperada</label>
                                            <select class="form-select" name="prioridad_id" id="prioridad_id" required>
                                                <?php foreach ($prioridades as $p): ?>
                                                    <option value="<?php echo $p['id']; ?>" <?php echo $p['nombre'] == 'Media' ? 'selected' : ''; ?>>
                                                        <?php echo $p['nombre']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="categoria_id">Categoría / Problema</label>
                                        <select class="form-select" name="categoria_id" id="categoria_id" required>
                                            <option value="">Seleccione una categoría...</option>
                                            <?php foreach ($categorias as $cat): ?>
                                                <option value="<?php echo $cat['id']; ?>" data-tipo="<?php echo $cat['tipo']; ?>">
                                                    <?php echo $cat['nombre']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="text-muted">El ticket será derivado automáticamente al área responsable.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="asunto">Asunto breve</label>
                                        <input type="text" class="form-control" name="asunto" id="asunto" placeholder="Ej: No funciona el internet en mi oficina" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="descripcion">Descripción detallada</label>
                                        <textarea class="form-control" name="descripcion" id="descripcion" rows="5" placeholder="Brinde todos los detalles posibles para ayudar al técnico..." required></textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Archivos Adjuntos (Opcional)</label>
                                        <input type="file" name="adjuntos[]" class="form-control" multiple>
                                        <small class="text-muted">Puedes seleccionar varias imágenes o documentos PDF.</small>
                                    </div>

                                    <div class="text-end">
                                        <a href="?c=tickets" class="btn btn-secondary me-2">Cancelar</a>
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="las la-paper-plane me-1"></i> Enviar Ticket
                                        </button>
                                    </div>
                                </form>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tipoSelect = document.getElementById('tipo');
            const catSelect = document.getElementById('categoria_id');
            const originalOptions = Array.from(catSelect.options);

            function filterCategories() {
                const selectedTipo = tipoSelect.value;
                
                // Limpiar y resetear el select de categorías
                catSelect.innerHTML = '';
                
                // Agregar la opción por defecto
                const defaultOption = originalOptions.find(opt => opt.value === "");
                if (defaultOption) catSelect.appendChild(defaultOption.cloneNode(true));

                // Filtrar y agregar las opciones que correspondan al tipo
                originalOptions.forEach(opt => {
                    if (opt.value !== "" && opt.getAttribute('data-tipo') === selectedTipo) {
                        catSelect.appendChild(opt.cloneNode(true));
                    }
                });
            }

            // Ejecutar al cambiar el tipo
            tipoSelect.addEventListener('change', filterCategories);

            // Ejecutar al cargar la página por primera vez
            filterCategories();
        });
    </script>
</body>
</html>
