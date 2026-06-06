<!-- Modal de Rol (Crear/Editar) -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="roleModalLabel">Nuevo Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="roleForm" action="?c=roles&a=save" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="role_id">
                    
                    <div class="mb-3">
                        <label for="nombre_rol" class="form-label">Nombre del Rol</label>
                        <input type="text" class="form-control" id="nombre_rol" name="nombre" placeholder="Ej: Supervisor de TI" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug_rol" class="form-label">Identificador (Slug)</label>
                        <input type="text" class="form-control" id="slug_rol" name="slug" placeholder="ej: supervisor_ti" required>
                        <small class="text-muted">Se usa internamente para validaciones de permisos.</small>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion_rol" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion_rol" name="descripcion" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="activo_rol" name="activo" checked>
                            <label class="form-check-label" for="activo_rol">Rol Activo</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>
