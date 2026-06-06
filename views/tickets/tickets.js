/**
 * Tickets Module JS - Hierarchical Flow
 */

document.addEventListener('DOMContentLoaded', function() {
    
// Manejo del Paso 1: Propósito -> Habilitar Paso 2 y Filtrar Categorías L1
    document.querySelectorAll('.btn-purpose').forEach(btn => {
        btn.addEventListener('change', function() {
            const purpose = this.value;
            const containerL1 = document.getElementById('container_lvl1');
            const containerL2 = document.getElementById('container_lvl2');
            const containerL3 = document.getElementById('container_lvl3');

            // Habilitar L1 y resetear niveles posteriores
            containerL1.classList.remove('opacity-50', 'pe-none');
            containerL2.classList.add('d-none');
            containerL3.classList.add('d-none');
            
            // Desmarcar categorías L1 seleccionadas
            document.querySelectorAll('.btn-lvl1').forEach(l1 => {
                l1.checked = false;
                // Filtrado opcional: Si es Trámite, solo mostrar la categoría de trámites
                // Si es Incidente/Solicitud, mostrar las técnicas
                const catType = l1.getAttribute('data-type');
                const label = document.querySelector(`label[for="${l1.id}"]`);
                
                if (purpose === 'tramite') {
                    if (catType === 'tramite') {
                        label.classList.remove('d-none');
                    } else {
                        label.classList.add('d-none');
                    }
                } else {
                    if (catType !== 'tramite') {
                        label.classList.remove('d-none');
                    } else {
                        label.classList.add('d-none');
                    }
                }
            });
        });
    });

    // 1. Manejo del Nivel 1 -> Carga Nivel 2
    document.querySelectorAll('.btn-lvl1').forEach(btn => {
        btn.addEventListener('change', function() {
            const parentId = this.value;
            loadLevel2(parentId);
        });
    });

    async function loadLevel2(parentId) {
        const container = document.getElementById('container_lvl2');
        const optionsDiv = document.getElementById('lvl2_options');
        const containerLvl3 = document.getElementById('container_lvl3');
        
        // Reset and hide dependent levels
        optionsDiv.innerHTML = '<div class="spinner-border spinner-border-sm text-primary"></div> Cargando subcategorías...';
        container.classList.remove('d-none');
        containerLvl3.classList.add('d-none');
        document.getElementById('cat_lvl3').innerHTML = '<option value="">-- Seleccionar Detalle --</option>';

        try {
            const response = await fetch(`?c=categorias&a=getChildren&parent_id=${parentId}`);
            const data = await response.json();

            if (data.length > 0) {
                optionsDiv.innerHTML = '';
                data.forEach(cat => {
                    const btnHtml = `
                        <input type="radio" class="btn-check btn-lvl2" name="cat_lvl2" id="cat2_${cat.id}" value="${cat.id}" autocomplete="off">
                        <label class="btn btn-outline-info px-3 py-2" for="cat2_${cat.id}">
                            ${cat.nombre}
                        </label>
                    `;
                    optionsDiv.innerHTML += btnHtml;
                });

                // Agregar evento a los nuevos botones de nivel 2
                document.querySelectorAll('.btn-lvl2').forEach(btn => {
                    btn.addEventListener('change', function() {
                        loadLevel3(this.value);
                    });
                });
            } else {
                optionsDiv.innerHTML = '<span class="text-muted">No hay sub-categorías disponibles.</span>';
            }
        } catch (error) {
            console.error('Error:', error);
            optionsDiv.innerHTML = '<span class="text-danger">Error al cargar opciones.</span>';
        }
    }

    // 2. Manejo del Nivel 2 -> Carga Nivel 3 (Select)
    async function loadLevel3(parentId) {
        const container = document.getElementById('container_lvl3');
        const select = document.getElementById('cat_lvl3');
        
        container.classList.remove('d-none');
        select.innerHTML = '<option value="">Cargando detalles...</option>';

        try {
            const response = await fetch(`?c=categorias&a=getChildren&parent_id=${parentId}`);
            const data = await response.json();

            select.innerHTML = '<option value="">-- Seleccionar Motivo Específico --</option>';
            if (data.length > 0) {
                data.forEach(cat => {
                    select.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
                });
            } else {
                select.innerHTML = '<option value="">No hay motivos específicos configurados</option>';
            }
        } catch (error) {
            console.error('Error:', error);
            select.innerHTML = '<option value="">Error al cargar.</option>';
        }
    }

    // 3. Envío del Ticket
    const ticketForm = document.getElementById('ticketForm');
    if (ticketForm) {
        ticketForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Validar que se llegó al nivel 3
            const catN3 = document.getElementById('cat_lvl3').value;
            if (!catN3) {
                Swal.fire('Atención', 'Por favor complete todos los niveles de clasificación.', 'warning');
                return;
            }

            // Validar archivos adjuntos (Extensiones y Peso Maximo)
            const fileInput = document.querySelector('input[type="file"][name="adjuntos[]"]');
            if (fileInput && fileInput.files.length > 0) {
                const allowedExt = ['pdf', 'jpg', 'jpeg', 'png', 'txt', 'log', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar'];
                const maxSize = 10 * 1024 * 1024; // 10MB
                let fileError = '';

                for (let i = 0; i < fileInput.files.length; i++) {
                    const file = fileInput.files[i];
                    const ext = file.name.split('.').pop().toLowerCase();
                    
                    if (!allowedExt.includes(ext)) {
                        fileError = `El archivo "${file.name}" tiene un formato no admitido.`;
                        break;
                    }
                    if (file.size > maxSize) {
                        fileError = `El archivo "${file.name}" supera el límite máximo de 10MB.`;
                        break;
                    }
                }

                if (fileError) {
                    Swal.fire('Archivo Inválido', fileError, 'warning');
                    return;
                }
            }

            const formData = new FormData(this);
            
            Swal.fire({
                title: 'Enviando Ticket...',
                text: 'Por favor espere un momento.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch('?c=tickets&a=save', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '¡Ticket Generado!',
                        text: `Su número de atención es: ${data.numero}`,
                        icon: 'success',
                        confirmButtonText: 'Ver mis Tickets'
                    }).then(() => {
                        window.location.href = '?c=tickets';
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Hubo un fallo en el servidor.', 'error');
            });
        });
    }
});
