/**
 * Roles Module JS
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inicializar DataTables
    const dataTableElement = document.getElementById('datatable_roles');
    let dataTable;
    if (dataTableElement) {
        dataTable = new simpleDatatables.DataTable("#datatable_roles", {
            searchable: true,
            fixedHeight: false,
            labels: {
                placeholder: "Buscar roles...",
                perPage: "registros por página",
                noRows: "No se encontraron roles",
                info: "Mostrando {start} a {end} de {rows} registros",
            }
        });
    }

    // 2. Manejo del Modal para "Nuevo Rol"
    const btnNuevo = document.querySelector('.btn-nuevo-rol');
    const roleModalEl = document.getElementById('roleModal');
    const roleModal = roleModalEl ? new bootstrap.Modal(roleModalEl) : null;
    const roleForm = document.getElementById('roleForm');
    const modalTitle = document.getElementById('roleModalLabel');

    if (btnNuevo && roleModal) {
        btnNuevo.addEventListener('click', function() {
            roleForm.reset();
            document.getElementById('role_id').value = '';
            modalTitle.innerText = 'Nuevo Rol del Sistema';
            roleModal.show();
        });
    }

    // 3. Manejo de "Editar Rol" y "Asignar Usuarios"
    document.addEventListener('click', function(e) {
        // EDITAR
        if (e.target.closest('.btn-edit-role')) {
            const btn = e.target.closest('.btn-edit-role');
            const data = JSON.parse(btn.getAttribute('data-role'));
            
            document.getElementById('role_id').value = data.id;
            document.getElementById('nombre_rol').value = data.nombre;
            document.getElementById('slug_rol').value = data.slug;
            document.getElementById('descripcion_rol').value = data.descripcion || '';
            document.getElementById('activo_rol').checked = data.activo == 1;

            modalTitle.innerText = 'Editar Rol';
            roleModal.show();
        }

        // ASIGNAR USUARIOS
        if (e.target.closest('.btn-assign-users')) {
            const btn = e.target.closest('.btn-assign-users');
            const roleId = btn.getAttribute('data-id');
            const roleName = btn.getAttribute('data-name');
            
            document.getElementById('target_role_name').innerText = roleName;
            loadUsersForAssignment(roleId);
            
            const assignModal = new bootstrap.Modal(document.getElementById('assignModal'));
            assignModal.show();
        }

        // ELIMINAR (Soft Delete)
        if (e.target.closest('.btn-delete-role')) {
            const btn = e.target.closest('.btn-delete-role');
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');

            Swal.fire({
                title: '¿Estás seguro?',
                text: `Deseas desactivar el rol: ${name}. Los usuarios con este rol podrían perder accesos.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);

                    fetch('?c=roles&a=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Desactivado', 'El rol ha sido desactivado.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo completar la acción.', 'error');
                        }
                    });
                }
            });
        }
    });

    // 4. Lógica de Asignación de Usuarios
    function loadUsersForAssignment(targetRoleId) {
        const tbody = document.getElementById('list_users_for_assignment');
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Cargando usuarios...</td></tr>';

        fetch('?c=roles&a=getUsersForAssignment')
            .then(response => response.json())
            .then(users => {
                tbody.innerHTML = '';
                users.forEach(user => {
                    const isSameRole = user.rol_id == targetRoleId;
                    const row = `
                        <tr>
                            <td>${user.username}</td>
                            <td>${user.nombres} ${user.apellidos}</td>
                            <td><span class="badge ${isSameRole ? 'bg-success' : 'bg-light text-dark'}">${user.rol_nombre || 'Sin Rol'}</span></td>
                            <td class="text-end">
                                ${isSameRole ? 
                                    '<button class="btn btn-xs btn-success disabled" disabled><i class="las la-check"></i> Asignado</button>' : 
                                    `<button class="btn btn-xs btn-outline-info btn-assign-now" data-user-id="${user.id}" data-role-id="${targetRoleId}">
                                        <i class="las la-user-plus"></i> Asignar
                                    </button>`
                                }
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });

                // Evento para botones de asignar
                document.querySelectorAll('.btn-assign-now').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const userId = this.getAttribute('data-user-id');
                        const roleId = this.getAttribute('data-role-id');
                        assignUserToRole(userId, roleId);
                    });
                });
            });
    }

    function assignUserToRole(userId, roleId) {
        const formData = new FormData();
        formData.append('user_id', userId);
        formData.append('role_id', roleId);

        fetch('?c=roles&a=assignToUser', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: '¡Asignado!',
                    text: 'El usuario ha sido movido al nuevo rol.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    loadUsersForAssignment(roleId);
                    // Opcional: recargar la página principal si se desea ver el cambio en la tabla
                });
            } else {
                Swal.fire('Error', 'No se pudo asignar el rol.', 'error');
            }
        });
    }

    // 5. Autogenerar Slug
    const inputNombre = document.getElementById('nombre_rol');
    const inputSlug = document.getElementById('slug_rol');
    if (inputNombre && inputSlug) {
        inputNombre.addEventListener('keyup', function() {
            const id = document.getElementById('role_id').value;
            if (!id) {
                inputSlug.value = inputNombre.value
                    .toLowerCase()
                    .replace(/[^\w ]+/g, '')
                    .replace(/ +/g, '_');
            }
        });
    }
});
