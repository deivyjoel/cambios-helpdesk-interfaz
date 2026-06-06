/**
 * Usuarios Module JS
 * Maneja la inicialización de DataTables y acciones CRUD con modales
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inicializar DataTables (Simple-Datatables del template)
    const dataTable = new simpleDatatables.DataTable("#datatable_usuarios", {
        searchable: true,
        fixedHeight: false,
        labels: {
            placeholder: "Buscar usuarios...",
            perPage: "registros por página",
            noRows: "No se encontraron usuarios",
            info: "Mostrando {start} a {end} de {rows} registros",
        }
    });

    // 2. Manejo del Modal para "Nuevo Usuario"
    const btnNuevo = document.querySelector('.btn-nuevo-usuario');
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const userForm = document.getElementById('userForm');
    const modalTitle = document.getElementById('userModalLabel');

    if (btnNuevo) {
        btnNuevo.addEventListener('click', function() {
            userForm.reset();
            document.getElementById('user_id').value = '';
            document.getElementById('password_help').innerText = 'Contraseña obligatoria para nuevos usuarios.';
            modalTitle.innerText = 'Nuevo Usuario';
            userModal.show();
        });
    }

    // 3. Manejo de "Editar Usuario" (Event Delegation para DataTables)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-edit-user')) {
            const btn = e.target.closest('.btn-edit-user');
            const data = JSON.parse(btn.getAttribute('data-user'));
            
            // Llenar campos
            document.getElementById('user_id').value = data.id;
            document.getElementById('username').value = data.username;
            document.getElementById('email').value = data.email;
            document.getElementById('nombres').value = data.nombres;
            document.getElementById('apellidos').value = data.apellidos;
            document.getElementById('area_id').value = data.area_id || '';
            document.getElementById('rol_id').value = data.rol_id || '';
            document.getElementById('activo').checked = data.activo == 1;

            document.getElementById('password_help').innerText = 'Dejar en blanco para mantener la contraseña actual.';
            modalTitle.innerText = 'Editar Usuario';
            userModal.show();
        }

        // 4. Manejo de "Eliminar" (Soft Delete) con SweetAlert2
        if (e.target.closest('.btn-delete-user')) {
            const btn = e.target.closest('.btn-delete-user');
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');

            Swal.fire({
                title: '¿Estás seguro?',
                text: `Deseas desactivar al usuario: ${name}`,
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

                    fetch('?c=usuarios&a=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Desactivado', 'El usuario ha sido desactivado.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo completar la acción.', 'error');
                        }
                    });
                }
            });
        }
    });
});
