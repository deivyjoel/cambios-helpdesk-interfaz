/**
 * Areas Module JS
 */

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    const dataTable = new simpleDatatables.DataTable("#datatable_areas", {
        searchable: true,
        fixedHeight: false,
        labels: {
            placeholder: "Buscar dependencias...",
            perPage: "registros por página",
            noRows: "No se encontraron áreas",
            info: "Mostrando {start} a {end} de {rows} registros",
        }
    });

    const modalArea = new bootstrap.Modal(document.getElementById('areaModal'));
    const modalAssign = new bootstrap.Modal(document.getElementById('assignAreaModal'));
    const formArea = document.getElementById('areaForm');

    // 1. Nueva Área / Editar
    document.querySelector('.btn-nueva-area').addEventListener('click', () => {
        formArea.reset();
        document.getElementById('area_id_val').value = '';
        document.getElementById('activo_area').checked = true;
        document.getElementById('areaModalLabel').innerText = 'Nueva Área / Dependencia';
        modalArea.show();
    });

    document.addEventListener('click', (e) => {
        // EDITAR ÁREA
        if (e.target.closest('.btn-edit-area')) {
            const data = JSON.parse(e.target.closest('.btn-edit-area').dataset.area);
            document.getElementById('area_id_val').value = data.id;
            document.getElementById('nombre_area').value = data.nombre;
            document.getElementById('siglas_area').value = data.siglas;
            document.getElementById('descripcion_area').value = data.descripcion || '';
            document.getElementById('activo_area').checked = data.activo == 1;
            
            document.getElementById('areaModalLabel').innerText = 'Editar Área: ' + data.nombre;
            modalArea.show();
        }

        // ELIMINAR / DESACTIVAR ÁREA
        if (e.target.closest('.btn-delete-area')) {
            const btn = e.target.closest('.btn-delete-area');
            const id = btn.dataset.id;
            const name = btn.dataset.name;

            Swal.fire({
                title: '¿Desactivar Dependencia?',
                text: `El área "${name}" ya no podrá recibir nuevos tickets, pero se mantendrá su historial para reportes de tesis.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);

                    fetch('?c=areas&a=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('¡Desactivada!', 'El área ha sido dada de baja correctamente.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', 'No se pudo completar la acción.', 'error');
                        }
                    });
                }
            });
        }

        // 2. Gestionar Asignación de Personal
        if (e.target.closest('.btn-assign-area')) {
            const btn = e.target.closest('.btn-assign-area');
            const areaId = btn.dataset.id;
            const areaName = btn.dataset.name;
            
            document.getElementById('target_area_name').innerText = areaName;
            
            loadUsersForAssignment(areaId);
            modalAssign.show();
        }
    });

    // Cargar usuarios para el modal de asignación
    function loadUsersForAssignment(areaId) {
        const tbody = document.getElementById('assign_users_list');
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Cargando personal institucional...</td></tr>';
        
        fetch('?c=areas&a=getUsersForAssignment')
            .then(res => res.json())
            .then(data => {
                tbody.innerHTML = '';
                data.users.forEach(user => {
                    const isInArea = user.area_id == areaId;
                    const row = `
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 25px; height: 25px;">
                                        <span class="text-primary fw-bold" style="font-size: 10px;">${user.nombres[0]}${user.apellidos[0]}</span>
                                    </div>
                                    <span class="fs-13">@${user.username}</span>
                                </div>
                            </td>
                            <td>${user.nombres} ${user.apellidos}</td>
                            <td><span class="badge bg-soft-secondary">${user.area_siglas || 'Sin Área'}</span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm ${isInArea ? 'btn-success disabled' : 'btn-outline-primary'} btn-do-assign" 
                                        data-user-id="${user.id}" data-area-id="${areaId}">
                                    ${isInArea ? '<i class="las la-check"></i> Asignado' : '<i class="las la-plus"></i> Asignar'}
                                </button>
                            </td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', row);
                });

                // Evento para asignar
                document.querySelectorAll('.btn-do-assign:not(.disabled)').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const userId = this.dataset.userId;
                        const areaId = this.dataset.areaId;
                        assignUserToArea(userId, areaId);
                    });
                });
            });
    }

    function assignUserToArea(userId, areaId) {
        const formData = new FormData();
        formData.append('user_id', userId);
        formData.append('area_id', areaId);

        fetch('?c=areas&a=assignUser', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: 'Personal asignado correctamente al área.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    loadUsersForAssignment(areaId);
                    
                });
            } else {
                Swal.fire('Error', data.message || 'No se pudo completar la asignación', 'error');
            }
        });
    }
});
