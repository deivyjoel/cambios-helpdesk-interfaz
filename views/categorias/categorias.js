/**
 * Categorias Module JS
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inicializar DataTables
    const dataTable = new simpleDatatables.DataTable("#datatable_categorias", {
        searchable: true,
        fixedHeight: false,
        labels: {
            placeholder: "Buscar categorías...",
            perPage: "registros por página",
            noRows: "No se encontraron categorías",
            info: "Mostrando {start} a {end} de {rows} registros",
        }
    });

    const modalCat = new bootstrap.Modal(document.getElementById('modalCategoria'));
    const formCat = document.getElementById('formCategoria');

    // 2. Nueva Categoría
    document.querySelector('.btn-nueva-categoria').addEventListener('click', () => {
        formCat.reset();
        document.getElementById('cat_id').value = '';
        document.getElementById('modalCategoriaLabel').innerText = 'Nueva Categoría de TI';
        modalCat.show();
    });

    // 3. Editar Categoría
    document.addEventListener('click', (e) => {
        if (e.target.closest('.btn-edit-categoria')) {
            const btn = e.target.closest('.btn-edit-categoria');
            const data = JSON.parse(btn.dataset.categoria);
            
            document.getElementById('cat_id').value = data.id;
            document.getElementById('nombre').value = data.nombre;
            document.getElementById('tipo').value = data.tipo;
            document.getElementById('area_id').value = data.area_id;
            document.getElementById('parent_id').value = data.parent_id || '';
            document.getElementById('sla_horas').value = data.sla_horas;

            document.getElementById('modalCategoriaLabel').innerText = 'Editar Clasificación';
            modalCat.show();
        }

        // 4. Eliminar
        if (e.target.closest('.btn-delete-categoria')) {
            const btn = e.target.closest('.btn-delete-categoria');
            const id = btn.dataset.id;
            const name = btn.dataset.name;

            Swal.fire({
                title: '¿Estás seguro?',
                text: `Deseas eliminar la categoría: ${name}. Esta acción no se puede deshacer si tiene registros asociados.`,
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

                    fetch('?c=categorias&a=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Eliminado', 'La categoría ha sido eliminada correctamente.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo completar la acción.', 'error');
                        }
                    });
                }
            });
        }
    });

    // 5. Procesar Guardado (AJAX)
    formCat.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('?c=categorias&a=save', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('¡Éxito!', data.message, 'success')
                .then(() => location.reload());
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(err => {
            Swal.fire('Error', 'Error de comunicación con el servidor.', 'error');
        });
    });
});
