/**
 * Prioridades Module JS
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inicializar DataTables
    const dataTable = new simpleDatatables.DataTable("#datatable_prioridades", {
        searchable: true,
        fixedHeight: false,
        labels: {
            placeholder: "Buscar prioridades...",
            perPage: "registros por página",
            noRows: "No se encontraron prioridades",
            info: "Mostrando {start} a {end} de {rows} registros",
        }
    });

    // 2. Manejo del Modal para "Nueva Prioridad"
    const btnNuevo = document.querySelector('.btn-nueva-prioridad');
    const prioridadModal = new bootstrap.Modal(document.getElementById('prioridadModal'));
    const prioridadForm = document.getElementById('prioridadForm');
    const modalTitle = document.getElementById('prioridadModalLabel');
    const inputColor = document.getElementById('color');
    const inputColorHex = document.getElementById('color_hex');

    if (btnNuevo) {
        btnNuevo.addEventListener('click', function() {
            prioridadForm.reset();
            document.getElementById('prioridad_id').value = '';
            inputColor.value = '#6c757d';
            inputColorHex.value = '#6C757D';
            modalTitle.innerText = 'Nueva Prioridad';
            prioridadModal.show();
        });
    }

    // Sincronizar selectores de color
    if (inputColor) {
        inputColor.addEventListener('input', function() {
            inputColorHex.value = this.value.toUpperCase();
        });
        inputColorHex.addEventListener('input', function() {
            if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                inputColor.value = this.value;
            }
        });
    }

    // 3. Manejo de "Editar Prioridad"
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-edit-prioridad')) {
            const btn = e.target.closest('.btn-edit-prioridad');
            const data = JSON.parse(btn.getAttribute('data-prioridad'));
            
            // Llenar campos
            document.getElementById('prioridad_id').value = data.id;
            document.getElementById('nombre').value = data.nombre;
            document.getElementById('color').value = data.color;
            document.getElementById('color_hex').value = data.color.toUpperCase();
            document.getElementById('sla_horas').value = data.sla_horas;
            document.getElementById('orden').value = data.orden;

            modalTitle.innerText = 'Editar Prioridad';
            prioridadModal.show();
        }

        // 4. Manejo de "Eliminar"
        if (e.target.closest('.btn-delete-prioridad')) {
            const btn = e.target.closest('.btn-delete-prioridad');
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');

            Swal.fire({
                title: '¿Eliminar prioridad?',
                text: `Deseas eliminar la prioridad: ${name}. Esta acción no se puede deshacer si tiene registros asociados.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);

                    fetch('?c=prioridades&a=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Eliminada', 'La prioridad ha sido eliminada.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo eliminar la prioridad.', 'error');
                        }
                    });
                }
            });
        }
    });

    // 5. Envío del Formulario (AJAX)
    prioridadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('?c=prioridades&a=save', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                prioridadModal.hide();
                Swal.fire('¡Éxito!', data.message, 'success')
                .then(() => location.reload());
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Error', 'Hubo un problema al procesar la solicitud.', 'error');
        });
    });
});
