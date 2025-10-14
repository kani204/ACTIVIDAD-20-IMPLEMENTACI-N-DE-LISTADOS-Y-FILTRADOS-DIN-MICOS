<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado Paginado de Viviendas - Ejercicio 2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .vivienda {
            border: 1px solid #ddd;
            margin: 15px 0;
            padding: 15px;
            border-radius: 5px;
            background-color: #fafafa;
        }
        .vivienda h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin: 10px 0;
        }
        .info-item {
            background-color: #ecf0f1;
            padding: 8px;
            border-radius: 3px;
        }
        .precio {
            font-size: 1.2em;
            font-weight: bold;
            color: #27ae60;
        }
        .extras {
            color: #8e44ad;
            font-style: italic;
        }
        .nav-links {
            text-align: center;
            margin: 20px 0;
        }
        .nav-links a {
            display: inline-block;
            margin: 0 10px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .nav-links a:hover {
            background-color: #2980b9;
        }
        .pagination {
            text-align: center;
            margin: 30px 0;
        }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 16px;
            margin: 0 4px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #333;
            border-radius: 4px;
        }
        .pagination a:hover {
            background-color: #e9ecef;
        }
        .pagination .current {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .pagination .disabled {
            color: #6c757d;
            cursor: not-allowed;
        }
        .info-pagina {
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📄 Listado Paginado de Viviendas - Ejercicio 2</h1>
        
        <div class="nav-links">
            <a href="listado.php">Listado Simple</a>
            <a href="listado_paginado.php">Listado Paginado</a>
            <a href="listado_avanzado.php">Listado Avanzado</a>
        </div>

        <?php
        // Incluir archivo de conexión
        include 'conexion.php';

        // Configuración de paginación
        $registrosPorPagina = 5;
        $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        
        // Validar página
        if ($pagina < 1) {
            $pagina = 1;
        }

        // Calcular el offset
        $offset = ($pagina - 1) * $registrosPorPagina;

        // Obtener el total de registros
        $consultaTotal = "SELECT COUNT(*) as total FROM viviendas";
        $resultadoTotal = mysqli_query($conexion, $consultaTotal);
        $totalRegistros = mysqli_fetch_assoc($resultadoTotal)['total'];
        $totalPaginas = ceil($totalRegistros / $registrosPorPagina);

        // Consulta con paginación
        $consulta = "SELECT * FROM viviendas ORDER BY precio DESC LIMIT $offset, $registrosPorPagina";
        $resultado = mysqli_query($conexion, $consulta);

        if (!$resultado) {
            die("Error en la consulta: " . mysqli_error($conexion));
        }

        // Mostrar información de la página
        echo "<div class='info-pagina'>";
        echo "<strong>Página $pagina de $totalPaginas</strong> - ";
        echo "Mostrando " . mysqli_num_rows($resultado) . " de $totalRegistros viviendas";
        echo "</div>";

        // Verificar si hay registros
        if (mysqli_num_rows($resultado) > 0) {
            // Mostrar cada vivienda
            while ($vivienda = mysqli_fetch_assoc($resultado)) {
                echo "<div class='vivienda'>";
                echo "<h3>🏡 " . htmlspecialchars($vivienda['tipo']) . " en " . htmlspecialchars($vivienda['zona']) . "</h3>";
                
                echo "<div class='info-grid'>";
                echo "<div class='info-item'><strong>ID:</strong> " . $vivienda['id'] . "</div>";
                echo "<div class='info-item'><strong>Dirección:</strong> " . htmlspecialchars($vivienda['direccion']) . "</div>";
                echo "<div class='info-item'><strong>Dormitorios:</strong> " . $vivienda['dormitorios'] . "</div>";
                echo "<div class='info-item'><strong>Tamaño:</strong> " . $vivienda['tamano'] . " m²</div>";
                echo "<div class='info-item precio'><strong>Precio:</strong> $" . number_format($vivienda['precio'], 2, ',', '.') . "</div>";
                echo "<div class='info-item extras'><strong>Extras:</strong> " . ($vivienda['extras'] ? htmlspecialchars($vivienda['extras']) : 'Ninguno') . "</div>";
                echo "</div>";
                
                echo "</div>";
            }

            // Mostrar paginación
            echo "<div class='pagination'>";
            
            // Botón "Primera página"
            if ($pagina > 1) {
                echo "<a href='?pagina=1'>« Primera</a>";
            } else {
                echo "<span class='disabled'>« Primera</span>";
            }

            // Botón "Anterior"
            if ($pagina > 1) {
                echo "<a href='?pagina=" . ($pagina - 1) . "'>‹ Anterior</a>";
            } else {
                echo "<span class='disabled'>‹ Anterior</span>";
            }

            // Números de página
            $inicio = max(1, $pagina - 2);
            $fin = min($totalPaginas, $pagina + 2);

            if ($inicio > 1) {
                echo "<a href='?pagina=1'>1</a>";
                if ($inicio > 2) {
                    echo "<span>...</span>";
                }
            }

            for ($i = $inicio; $i <= $fin; $i++) {
                if ($i == $pagina) {
                    echo "<span class='current'>$i</span>";
                } else {
                    echo "<a href='?pagina=$i'>$i</a>";
                }
            }

            if ($fin < $totalPaginas) {
                if ($fin < $totalPaginas - 1) {
                    echo "<span>...</span>";
                }
                echo "<a href='?pagina=$totalPaginas'>$totalPaginas</a>";
            }

            // Botón "Siguiente"
            if ($pagina < $totalPaginas) {
                echo "<a href='?pagina=" . ($pagina + 1) . "'>Siguiente ›</a>";
            } else {
                echo "<span class='disabled'>Siguiente ›</span>";
            }

            // Botón "Última página"
            if ($pagina < $totalPaginas) {
                echo "<a href='?pagina=$totalPaginas'>Última »</a>";
            } else {
                echo "<span class='disabled'>Última »</span>";
            }

            echo "</div>";
        } else {
            echo "<p>No se encontraron viviendas en la base de datos.</p>";
        }

        // Cerrar conexión
        cerrarConexion($conexion);
        ?>

        <div class="nav-links">
            <a href="listado.php">Listado Simple</a>
            <a href="listado_paginado.php">Listado Paginado</a>
            <a href="listado_avanzado.php">Listado Avanzado</a>
        </div>
    </div>
</body>
</html>
