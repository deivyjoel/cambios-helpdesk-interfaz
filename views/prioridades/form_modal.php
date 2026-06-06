<!-- Priority Form Modal -->
<div class="modal fade" id="prioridadModal" tabindex="-1" aria-labelledby="prioridadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="prioridadModalLabel">Configurar Prioridad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="prioridadForm">
                <div class="modal-body">
                    <input type="hidden" id="prioridad_id" name="id">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Nivel</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej: Crítica, Alta, Media, Baja">
                    </div>

                    <div class="mb-3">
                        <label for="color" class="form-label">Color de Identificación</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" class="form-control form-control-color" id="color" name="color" value="#6c757d" title="Selecciona un color">
                            <input type="text" class="form-control" id="color_hex" placeholder="#000000" maxlength="7">
                        </div>
                        <div class="form-text">Este color se usará en los badges y bordes de los tickets.</div>
                    </div>

                    <div class="mb-3">
                        <label for="sla_horas" class="form-label">Tiempo SLA (Horas)</label>
                        <input type="number" class="form-control" id="sla_horas" name="sla_horas" required min="1">
                        <div class="form-text">Tiempo máximo de resolución para esta prioridad.</div>
                    </div>

                    <div class="mb-3">
                        <label for="orden" class="form-label">Orden de Visualización</label>
                        <input type="number" class="form-control" id="orden" name="orden" value="0">
                        <div class="form-text">Define la posición en listas desplegables (menor es primero).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Prioridad</button>
                </div>
            </form>
        </div>
    </div>
</div>
