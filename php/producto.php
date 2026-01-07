<?php
require 'bd.php';
require 'validaciones.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET'){
    $codigo_producto = isset($_GET['codigo_producto']) ? $_GET['codigo_producto'] : null;
    try {
        if ($codigo_producto === null) {
            throw new Exception('codigo_producto invalido o no proporcionado');
        }
        $result = $pdo->prepare("SELECT codigo FROM productos WHERE codigo = :codigo_producto");
        $result->execute(['codigo_producto' => $codigo_producto]);
        $producto = $result->fetch(PDO::FETCH_ASSOC);
        header('Content-Type: application/json');
        echo json_encode($producto);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error fetching producto: ' . $e->getMessage()]);
    }
}elseif ($method === 'POST'){
    $codigo = isset($_POST['codigo']) ? trim($_POST['codigo']) : null;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : null;
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : null;
    $precio = isset($_POST['precio']) ? trim($_POST['precio']) : null;
    $moneda_id = isset($_POST['moneda']) ? trim($_POST['moneda']) : null;
    $sucursal_id = isset($_POST['sucursal']) ? trim($_POST['sucursal']) : null;
    $materiales = isset($_POST['material']) ? $_POST['material'] : [];

    $errores = [];
    if ($e = validateCodigo($codigo, $pdo)) {
        $errores['codigo'] = $e;
    }
    if ($e = validateNombre($nombre)) {
        $errores['nombre'] = $e;
    }
    if ($e = validatePrecio($precio)) {
        $errores['precio'] = $e;
    }
    if ($e = validateMoneda($moneda_id, $pdo)) {
        $errores['moneda_id'] = $e;
    }
    if ($e = validateSucursal($sucursal_id, $pdo)) {
        $errores['sucursal_id'] = $e;
    }
    if ($e = validateMaterial($materiales, $pdo)) {
        $errores['materiales'] = $e;
    }
    if ($e = validateDescripcion($descripcion)) {
        $errores['descripcion'] = $e;
    }
    if (!empty($errores)) {
        http_response_code(400);
        echo json_encode(['errores' => $errores]);
        exit;
    }
    try{
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, moneda_id, sucursal_id) VALUES (:codigo, :nombre, :descripcion, :precio, :moneda_id, :sucursal_id)");
        $stmt->execute([
            'codigo' => $codigo,
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'moneda_id' => $moneda_id,
            'sucursal_id' => $sucursal_id
        ]);
        $producto_id = $pdo->lastInsertId();
        $stmtMaterial = $pdo->prepare("INSERT INTO producto_material (producto_id, material_id) VALUES (:producto_id, :material_id)");
        foreach ($materiales as $material_id) {
            $stmtMaterial->execute([
                'producto_id' => $producto_id,
                'material_id' => $material_id
            ]);
        }
        $pdo->commit();

        header('Content-Type: application/json');
        http_response_code(201);
        echo json_encode(['mensaje' => 'Producto creado exitosamente']);
    } catch (PDOException $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear el producto: ' . $e->getMessage()]);
    }
}else{
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}