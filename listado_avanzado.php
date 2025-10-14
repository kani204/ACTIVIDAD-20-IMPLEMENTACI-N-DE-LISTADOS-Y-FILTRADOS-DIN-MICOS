<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado Avanzado con Filtros - Actividad 20</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="estilos.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar de filtros -->
            <div class="col-md-3 sidebar">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-filter"></i> Filtros de Búsqueda</h5>
                    </div>
                    <div class="card-body">
                        <form id="filtrosForm">
                            <!-- Filtro por tipo -->
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo de Vivienda</label>
                                <select class="form-select" id="tipo" name="tipo">
                                    <option value="">Todos los tipos</option>
                                    <option value="Casa">Casa</option>
                                    <option value="Departamento">Departamento</option>
                                </select>
                            </div>

                            <!-- Filtro por zona -->
                            <div class="mb-3">
                                <label for="zona" class="form-label">Zona</label>
                                <select class="form-select" id="zona" name="zona">
                                    <option value="">Todas las zonas</option>
                                    <option value="Norte">Norte</option>
                                    <option value="Sur">Sur</option>
                                    <option value="Este">Este</option>
                                    <option value="Oeste">Oeste</option>
                                    <option value="Centro">Centro</option>
                                </select>
                            </div>

                            <!-- Filtro por dormitorios -->
                            <div class="mb-3">
                                <label for="dormitorios" class="form-label">Dormitorios</label>
                                <select class="form-select" id="dormitorios" name="dormitorios">
                                    <option value="">Cualquier cantidad</option>
                                    <option value="1">1 dormitorio</option>
                                    <option value="2">2 dormitorios</option>
                                    <option value="3">3 dormitorios</option>
                                    <option value="4">4 dormitorios</option>
                                    <option value="5">5 dormitorios</option>
                                </select>
                            </div>

                            <!-- Filtro por precio -->
                            <div class="mb-3">
                                <label for="precio_min" class="form-label">Precio Mínimo</label>
                                <input type="number" class="form-control" id="precio_min" name="precio_min" placeholder="0">
                            </div>

                            <div class="mb-3">
                                <label for="precio_max" class="form-label">Precio Máximo</label>
                                <input type="number" class="form-control" id="precio_max" name="precio_max" placeholder="999999">
                            </div>

                            <!-- Filtro por extras -->
                            <div class="mb-3">
                                <label class="form-label">Extras</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="piscina" name="extras[]" value="Piscina">
                                    <label class="form-check-label" for="piscina">Piscina</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="jardin" name="extras[]" value="Jardín">
                                    <label class="form-check-label" for="jardin">Jardín</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="garage" name="extras[]" value="Garage">
                                    <label class="form-check-label" for="garage">Garage</label>
                                </div>
                            </div>

                            <!-- Botones -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="limpiarFiltros()">
                                    <i class="fas fa-eraser"></i> Limpiar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Navegación -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6>Navegación</h6>
                        <div class="d-grid gap-2">
                            <a href="listado.php" class="btn btn-outline-primary btn-sm">Listado Simple</a>
                            <a href="listado_paginado.php" class="btn btn-outline-primary btn-sm">Listado Paginado</a>
                            <a href="listado_avanzado.php" class="btn btn-primary btn-sm">Listado Avanzado</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-home"></i> Listado Avanzado de Viviendas</h4>
                        <div class="btn-group" role="group">
                            <button class="btn btn-outline-secondary" onclick="cambiarVista('grid')">
                                <i class="fas fa-th"></i> Cuadrícula
                            </button>
                            <button class="btn btn-outline-secondary" onclick="cambiarVista('list')">
                                <i class="fas fa-list"></i> Lista
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Información de resultados -->
                        <div id="infoResultados" class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Cargando viviendas...
                        </div>

                        <!-- Contenedor de resultados -->
                        <div id="resultados" class="row">
                            <!-- Los resultados se cargarán aquí dinámicamente -->
                        </div>

                        <!-- Paginación -->
                        <nav id="paginacion" class="mt-4">
                            <!-- La paginación se generará dinámicamente -->
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="ajax.js"></script>
    <script>
        // Cargar viviendas al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            cargarViviendas();
        });

        // Manejar envío del formulario de filtros
        document.getElementById('filtrosForm').addEventListener('submit', function(e) {
            e.preventDefault();
            cargarViviendas();
        });

        // Función para limpiar filtros
        function limpiarFiltros() {
            document.getElementById('filtrosForm').reset();
            cargarViviendas();
        }

        // Función para cambiar vista
        function cambiarVista(tipo) {
            const contenedor = document.getElementById('resultados');
            if (tipo === 'grid') {
                contenedor.className = 'row';
            } else {
                contenedor.className = 'list-view';
            }
            
            // Actualizar botones
            document.querySelectorAll('.btn-group button').forEach(btn => {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-outline-secondary');
            });
            event.target.classList.remove('btn-outline-secondary');
            event.target.classList.add('btn-secondary');
        }
    </script>
</body>
</html>
