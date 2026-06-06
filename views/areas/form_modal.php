<!-- Modal de Área (Crear/Editar) -->
<div class="modal fade" id="areaModal" tabindex="-1" aria-labelledby="areaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="areaModalLabel">Nueva Área / Dependencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="areaForm" action="?c=areas&a=save" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="area_id_val">
                    
                    <div class="mb-3">
                        <label for="nombre_area" class="form-label">Nombre de la Dependencia</label>
                        <input type="text" class="form-control" id="nombre_area" name="nombre" placeholder="Ej: Gerencia de Recursos Humanos" required>
                    </div>

                    <div class="mb-3">
                        <label for="siglas_area" class="form-label">Siglas</label>
                        <input type="text" class="form-control" id="siglas_area" name="siglas" placeholder="Ej: GRRH" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion_area" class="form-label">Descripción / Observaciones</label>
                        <textarea class="form-control" id="descripcion_area" name="descripcion" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="activo_area" name="activo" checked>
                            <label class="form-check-label" for="activo_area">Área Activa</label>
                        </div>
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
