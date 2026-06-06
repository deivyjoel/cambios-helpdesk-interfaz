<!-- Modal de Asignación de Usuarios a un Área -->
<div class="modal fade" id="assignAreaModal" tabindex="-1" aria-labelledby="assignAreaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-subtle">
                <h5 class="modal-title text-dark" id="assignAreaModalLabel">Asignar Personal al Área</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Gestione el personal de: <strong id="target_area_name" class="text-dark"></strong></p>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Personal Institucional</th>
                                <th>Referencia</th>
                                <th class="text-end">Asignación</th>
                            </tr>
                        </thead>
                        <tbody id="assign_users_list">
                            <!-- Se carga vía AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
