<?php
/**
 * API para obtener viviendas con filtros y paginación
 * Actividad 20 - Listados y Filtrados Dinámicos
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar peticiones OPTIONS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Incluir archivo de conexión
include 'conexion.php';

try {
    // Obtener parámetros
    $pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
    $registrosPorPagina = isset($_POST['registros_por_pagina']) ? (int)$_POST['registros_por_pagina'] : 6;
    
    // Validar página
    if ($pagina < 1) $pagina = 1;
    
    // Calcular offset
    $offset = ($pagina - 1) * $registrosPorPagina;
    
    // Construir consulta base
    $consulta = "SELECT * FROM viviendas WHERE 1=1";
    $parametros = [];
    $tipos = '';
    
    // Aplicar filtros
    if (!empty($_POST['tipo'])) {
        $consulta .= " AND tipo = ?";
        $parametros[] = $_POST['tipo'];
        $tipos .= 's';
    }
    
    if (!empty($_POST['zona'])) {
        $consulta .= " AND zona = ?";
        $parametros[] = $_POST['zona'];
        $tipos .= 's';
    }
    
    if (!empty($_POST['dormitorios'])) {
        $consulta .= " AND dormitorios = ?";
        $parametros[] = (int)$_POST['dormitorios'];
        $tipos .= 'i';
    }
    
    if (!empty($_POST['precio_min'])) {
        $consulta .= " AND precio >= ?";
        $parametros[] = (float)$_POST['precio_min'];
        $tipos .= 'd';
    }
    
    if (!empty($_POST['precio_max'])) {
        $consulta .= " AND precio <= ?";
        $parametros[] = (float)$_POST['precio_max'];
        $tipos .= 'd';
    }
    
    // Filtro por extras
    if (!empty($_POST['extras']) && is_array($_POST['extras'])) {
        $condicionesExtras = [];
        foreach ($_POST['extras'] as $extra) {
            $condicionesExtras[] = "FIND_IN_SET(?, extras) > 0";
            $parametros[] = $extra;
            $tipos .= 's';
        }
        if (!empty($condicionesExtras)) {
            $consulta .= " AND (" . implode(' OR ', $condicionesExtras) . ")";
        }
    }
    
    // Ordenar por precio descendente
    $consulta .= " ORDER BY precio DESC";
    
    // Obtener total de registros
    $consultaTotal = "SELECT COUNT(*) as total FROM viviendas WHERE 1=1";
    $consultaTotal .= substr($consulta, strpos($consulta, " AND"), strpos($consulta, " ORDER BY") - strpos($consulta, " AND"));
    
    $stmtTotal = mysqli_prepare($conexion, $consultaTotal);
    if ($stmtTotal && !empty($parametros)) {
        mysqli_stmt_bind_param($stmtTotal, $tipos, ...$parametros);
    }
    mysqli_stmt_execute($stmtTotal);
    $resultadoTotal = mysqli_stmt_get_result($stmtTotal);
    $totalRegistros = mysqli_fetch_assoc($resultadoTotal)['total'];
    mysqli_stmt_close($stmtTotal);
    
    // Aplicar paginación
    $consulta .= " LIMIT ?, ?";
    $parametros[] = $offset;
    $parametros[] = $registrosPorPagina;
    $tipos .= 'ii';
    
    // Ejecutar consulta principal
    $stmt = mysqli_prepare($conexion, $consulta);
    if ($stmt && !empty($parametros)) {
        mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
    }
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    // Obtener viviendas
    $viviendas = [];
    while ($vivienda = mysqli_fetch_assoc($resultado)) {
        $viviendas[] = $vivienda;
    }
    
    mysqli_stmt_close($stmt);
    
    // Calcular información de paginación
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $registrosMostrados = count($viviendas);
    
    // Preparar respuesta
    $respuesta = [
        'success' => true,
        'viviendas' => $viviendas,
        'paginacion' => [
            'pagina_actual' => $pagina,
            'total_paginas' => $totalPaginas,
            'registros_por_pagina' => $registrosPorPagina,
            'total_registros' => $totalRegistros,
            'registros_mostrados' => $registrosMostrados
        ]
    ];
    
    // Agregar información de paginación al nivel principal para compatibilidad
    $respuesta['pagina_actual'] = $pagina;
    $respuesta['total_paginas'] = $totalPaginas;
    $respuesta['total_registros'] = $totalRegistros;
    $respuesta['registros_mostrados'] = $registrosMostrados;
    
    echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error en el servidor: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
} finally {
    // Cerrar conexión
    cerrarConexion($conexion);
}
?>
