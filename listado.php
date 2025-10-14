<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Viviendas - Ejercicio 1</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🏠 Listado de Viviendas - Ejercicio 1</h1>
        
        <div class="nav-links">
            <a href="listado.php">Listado Simple</a>
            <a href="listado_paginado.php">Listado Paginado</a>
            <a href="listado_avanzado.php">Listado Avanzado</a>
        </div>

        <?php
        // Incluir archivo de conexión
        include 'conexion.php';

        // Consulta para obtener todas las viviendas
        $consulta = "SELECT * FROM viviendas ORDER BY precio DESC";
        $resultado = mysqli_query($conexion, $consulta);

        if (!$resultado) {
            die("Error en la consulta: " . mysqli_error($conexion));
        }

        // Verificar si hay registros
        if (mysqli_num_rows($resultado) > 0) {
            echo "<h2>Total de viviendas: " . mysqli_num_rows($resultado) . "</h2>";
            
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
