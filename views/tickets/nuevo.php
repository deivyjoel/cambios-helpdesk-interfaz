<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php 
        $title = "Nuevo Ticket de Soporte";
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
                        <div class="page-title-box">
                            <h4 class="page-title">Generar Nuevo Ticket</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h4 class="card-title">Formulario de Solicitud TI</h4>
                                <p class="text-muted mb-0">Por favor, detalle su problema técnico siguiendo los pasos de clasificación.</p>
                            </div>
                            <div class="card-body">
                                <form id="ticketForm" enctype="multipart/form-data">
                                    <div class="row">
                                        <!-- Paso 0: Propósito del Ticket -->
                                        <div class="col-md-12 mb-4">
                                            <label class="form-label fw-bold">Paso 1: ¿Qué desea realizar hoy?</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                <div class="flex-grow-1">
                                                    <input type="radio" class="btn-check btn-purpose" name="tipo" id="type_incidente" value="incidente" autocomplete="off" required>
                                                    <label class="btn btn-outline-danger w-100 p-3 h-100 d-flex flex-column align-items-center justify-content-center" for="type_incidente">
                                                        <i class="las la-exclamación-triangle fs-24 mb-1"></i>
                                                        <span class="fw-bold">INCIDENTE</span>
                                                        <small class="d-block mt-1 fs-11 opacity-75">Algo no funciona o está fallando</small>
                                                    </label>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <input type="radio" class="btn-check btn-purpose" name="tipo" id="type_solicitud" value="solicitud" autocomplete="off">
                                                    <label class="btn btn-outline-success w-100 p-3 h-100 d-flex flex-column align-items-center justify-content-center" for="type_solicitud">
                                                        <i class="las la-plus-circle fs-24 mb-1"></i>
                                                        <span class="fw-bold">SOLICITUD</span>
                                                        <small class="d-block mt-1 fs-11 opacity-75">Necesito un nuevo acceso o servicio</small>
                                                    </label>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <input type="radio" class="btn-check btn-purpose" name="tipo" id="type_tramite" value="tramite" autocomplete="off">
                                                    <label class="btn btn-outline-info w-100 p-3 h-100 d-flex flex-column align-items-center justify-content-center" for="type_tramite">
                                                        <i class="las la-file-contract fs-24 mb-1"></i>
                                                        <span class="fw-bold">TRÁMITE / GESTIÓN</span>
                                                        <small class="d-block mt-1 fs-11 opacity-75">Baja de equipos, préstamos, etc.</small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Paso 1: Clasificación General (Inicialmente deshabilitado) -->
                                        <div class="col-md-12 mb-4 opacity-50 pe-none" id="container_lvl1">
                                            <label class="form-label fw-bold">Paso 2: Seleccione el área técnica relacionada</label>
                                            <div class="d-flex flex-wrap gap-2" id="lvl1_options">
                                                <?php foreach ($categoriasPadre as $cat): ?>
                                                    <input type="radio" class="btn-check btn-lvl1" name="cat_lvl1" id="cat1_<?php echo $cat['id']; ?>" value="<?php echo $cat['id']; ?>" data-type="<?php echo $cat['tipo']; ?>" autocomplete="off">
                                                    <label class="btn btn-outline-primary px-4 py-2" for="cat1_<?php echo $cat['id']; ?>">
                                                        <i class="las la-cog fs-18"></i><br><?php echo $cat['nombre']; ?>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Paso 2: Subcategoría (Oculto inicialmente) -->
                                        <div class="col-md-12 mb-4 d-none" id="container_lvl2">
                                            <label class="form-label fw-bold">2. Seleccione el elemento afectado</label>
                                            <div class="d-flex flex-wrap gap-2" id="lvl2_options">
                                                <!-- Se carga vía AJAX -->
                                            </div>
                                        </div>

                                        <!-- Paso 3: Motivo Detallado (Oculto inicialmente) -->
                                        <div class="col-md-12 mb-4 d-none" id="container_lvl3">
                                            <label class="form-label fw-bold">3. ¿Cuál es el motivo específico?</label>
                                            <select class="form-select form-select-lg border-primary" id="cat_lvl3" name="categoria_n3_id" required>
                                                <option value="">-- Seleccionar Detalle --</option>
                                            </select>
                                        </div>

                                        <hr>

                                        <!-- Detalles del Ticket -->
                                        <div class="col-md-8 mb-3 mt-2">
                                            <label for="asunto" class="form-label">Asunto / Resumen Corto</label>
                                            <input type="text" class="form-control" id="asunto" name="asunto" required placeholder="Ej: No puedo entrar al SINOE">
                                        </div>

                                        <div class="col-md-4 mb-3 mt-2">
                                            <label for="prioridad_id" class="form-label">Prioridad Sugerida</label>
                                            <select class="form-select" id="prioridad_id" name="prioridad_id" required>
                                                <?php foreach ($prioridades as $p): ?>
                                                    <option value="<?php echo $p['id']; ?>" <?php echo $p['nombre'] == 'Media' ? 'selected' : ''; ?>>
                                                        <?php echo $p['nombre']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label for="descripcion" class="form-label">Descripción Detallada</label>
                                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required placeholder="Describa el error, mensaje que le aparece, o lo que necesita..."></textarea>
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label class="form-label">Adjuntar evidencia (Documentos, Imágenes, Archivos de texto o ZIP)</label>
                                            <p class="text-muted fs-12 mb-2">Formatos permitidos: PDF, Word, Excel, PPT, JPG, PNG, TXT, LOG, ZIP, RAR. (Máx. 10MB por archivo)</p>
                                            <input type="file" class="form-control" name="adjuntos[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.txt,.log,.zip,.rar" />
                                        </div>

                                        <!-- El campo 'tipo' ahora se captura vía radio buttons en el Paso 1 -->

                                        <div class="col-12 mt-4 text-start">
                                            <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                                                <i class="las la-paper-plane me-1"></i> Enviar Ticket a Soporte
                                            </button>
                                        </div>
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
    <script src="<?php echo BASE_URL; ?>views/tickets/tickets.js"></script>
</body>
</html>
