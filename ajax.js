/**
 * Archivo JavaScript para manejo de AJAX
 * Actividad 20 - Listados y Filtrados Dinámicos
 */

let paginaActual = 1;
const registrosPorPagina = 6;

// Función para cargar viviendas con filtros
function cargarViviendas(pagina = 1) {
    paginaActual = pagina;
    
    // Mostrar indicador de carga
    document.getElementById('infoResultados').innerHTML = 
        '<i class="fas fa-spinner fa-spin"></i> Cargando viviendas...';
    
    // Obtener datos del formulario
    const formData = new FormData(document.getElementById('filtrosForm'));
    formData.append('pagina', pagina);
    formData.append('registros_por_pagina', registrosPorPagina);
    
    // Realizar petición AJAX
    fetch('api_viviendas.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        mostrarResultados(data);
        mostrarPaginacion(data);
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('infoResultados').innerHTML = 
            '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Error al cargar los datos</div>';
    });
}

// Función para mostrar resultados
function mostrarResultados(data) {
    const contenedor = document.getElementById('resultados');
    const info = document.getElementById('infoResultados');
    
    // Mostrar información de resultados
    info.innerHTML = `
        <i class="fas fa-info-circle"></i> 
        Mostrando ${data.registros_mostrados} de ${data.total_registros} viviendas 
        (Página ${data.pagina_actual} de ${data.total_paginas})
    `;
    
    if (data.viviendas.length === 0) {
        contenedor.innerHTML = `
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <i class="fas fa-search"></i> No se encontraron viviendas con los filtros aplicados
                </div>
            </div>
        `;
        return;
    }
    
    // Generar HTML para cada vivienda
    let html = '';
    data.viviendas.forEach(vivienda => {
        const extras = vivienda.extras ? vivienda.extras.split(',') : [];
        const extrasHtml = extras.map(extra => 
            `<span class="badge bg-secondary me-1">${extra.trim()}</span>`
        ).join('');
        
        html += `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">${vivienda.tipo}</h6>
                        <small class="text-muted">ID: ${vivienda.id}</small>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-primary">$${formatearPrecio(vivienda.precio)}</h5>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt text-muted"></i> 
                            ${vivienda.zona} - ${vivienda.direccion}
                        </p>
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <small class="text-muted">Dormitorios</small><br>
                                <strong>${vivienda.dormitorios}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Tamaño</small><br>
                                <strong>${vivienda.tamano} m²</strong>
                            </div>
                        </div>
                        ${extrasHtml ? `<div class="mb-2">${extrasHtml}</div>` : ''}
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="verDetalle(${vivienda.id})">
                            <i class="fas fa-eye"></i> Ver Detalle
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    contenedor.innerHTML = html;
}

// Función para mostrar paginación
function mostrarPaginacion(data) {
    const contenedor = document.getElementById('paginacion');
    
    if (data.total_paginas <= 1) {
        contenedor.innerHTML = '';
        return;
    }
    
    let html = '<ul class="pagination justify-content-center">';
    
    // Botón anterior
    if (data.pagina_actual > 1) {
        html += `<li class="page-item">
            <a class="page-link" href="#" onclick="cargarViviendas(${data.pagina_actual - 1})">
                <i class="fas fa-chevron-left"></i> Anterior
            </a>
        </li>`;
    } else {
        html += `<li class="page-item disabled">
            <span class="page-link"><i class="fas fa-chevron-left"></i> Anterior</span>
        </li>`;
    }
    
    // Números de página
    const inicio = Math.max(1, data.pagina_actual - 2);
    const fin = Math.min(data.total_paginas, data.pagina_actual + 2);
    
    if (inicio > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarViviendas(1)">1</a></li>`;
        if (inicio > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    for (let i = inicio; i <= fin; i++) {
        if (i === data.pagina_actual) {
            html += `<li class="page-item active">
                <span class="page-link">${i}</span>
            </li>`;
        } else {
            html += `<li class="page-item">
                <a class="page-link" href="#" onclick="cargarViviendas(${i})">${i}</a>
            </li>`;
        }
    }
    
    if (fin < data.total_paginas) {
        if (fin < data.total_paginas - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `<li class="page-item">
            <a class="page-link" href="#" onclick="cargarViviendas(${data.total_paginas})">${data.total_paginas}</a>
        </li>`;
    }
    
    // Botón siguiente
    if (data.pagina_actual < data.total_paginas) {
        html += `<li class="page-item">
            <a class="page-link" href="#" onclick="cargarViviendas(${data.pagina_actual + 1})">
                Siguiente <i class="fas fa-chevron-right"></i>
            </a>
        </li>`;
    } else {
        html += `<li class="page-item disabled">
            <span class="page-link">Siguiente <i class="fas fa-chevron-right"></i></span>
        </li>`;
    }
    
    html += '</ul>';
    contenedor.innerHTML = html;
}

// Función para formatear precio
function formatearPrecio(precio) {
    return new Intl.NumberFormat('es-AR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(precio);
}

// Función para ver detalle (placeholder)
function verDetalle(id) {
    alert(`Detalle de la vivienda ID: ${id}\n\nEsta funcionalidad se puede expandir para mostrar más información.`);
}
