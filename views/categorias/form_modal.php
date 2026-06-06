<!-- Modal de Categoría (Crear/Editar) -->
<div class="modal fade" id="modalCategoria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCategoriaLabel">Categoría de TI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCategoria">
                <div class="modal-body">
                    <input type="hidden" name="id" id="cat_id">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la Categoría</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Ticket</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="incidente">Incidente</option>
                            <option value="solicitud">Solicitud</option>
                            <option value="tramite">Trámite</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="area_id" class="form-label">Área Resolutora (Destino)</label>
                        <select class="form-select" id="area_id" name="area_id" required>
                            <?php foreach ($areas as $a): ?>
                                <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Categoría Padre (Jerarquía)</label>
                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">--- Es Categoría Principal ---</option>
                            <?php foreach ($parents as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sla_horas" class="form-label">Tiempo SLA Sugerido (Horas)</label>
                        <input type="number" class="form-control" id="sla_horas" name="sla_horas" value="48">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
