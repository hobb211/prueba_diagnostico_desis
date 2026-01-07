<?php
function validateCodigo($codigo, PDO $pdo) {
    if (empty($codigo)){
        return "El código del producto no puede estar en blanco.";
    };
    if (preg_match('/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/', $codigo) !== 1){
        return "El código del producto debe contener letras y números.";
    };
    if (strlen($codigo) < 5 || strlen($codigo) > 15){
        return "El código del producto debe tener entre 5 y 15 caracteres.";
    };
    $result = $pdo->prepare("SELECT codigo FROM productos WHERE codigo = :codigo_producto");
    $result->execute(['codigo_producto' => $codigo]);
    if ($result->fetch(PDO::FETCH_ASSOC)) {
        return "El código del producto ya existe.";
    };
    return null;
}

function validateNombre($nombre) {
    if (empty($nombre)){
        return "El nombre del producto no puede estar en blanco.";
    };
    if (strlen($nombre) < 2 || strlen($nombre) > 50) {
        return "El nombre del producto debe tener entre 2 y 50 caracteres.";
    };
    return null;
}

function validatePrecio($precio) {
    if (empty($precio)){
        return "El precio del producto no puede estar en blanco.";
    };
    if (!preg_match('/^\d+(\.\d{1,2})?$/', $precio)){
        return "El precio del producto debe ser un número positivo con hasta dos decimales.";
    };
    return null;
}

function validateSucursal($sucursalId, PDO $pdo) {
    if (empty($sucursalId)){
        return "No se ha seleccionado una sucursal.";
    };
    if (!is_numeric($sucursalId)){
        return "ID de sucursal inválido.";
    };
    $result = $pdo->prepare("SELECT id FROM sucursales WHERE id = :sucursal_id");
    $result->execute(['sucursal_id' => $sucursalId]);
    if (!$result->fetch(PDO::FETCH_ASSOC)) {
        return "La sucursal seleccionada no existe.";
    };
    return null;
}

function validateMoneda($monedaId, PDO $pdo) {
    if (empty($monedaId)){
        return "No se ha seleccionado una moneda.";
    };
    if (!is_numeric($monedaId)){
        return "ID de moneda inválido.";
    };
    $result = $pdo->prepare("SELECT id FROM monedas WHERE id = :moneda_id");
    $result->execute(['moneda_id' => $monedaId]);
    if (!$result->fetch(PDO::FETCH_ASSOC)) {
        return "La moneda seleccionada no existe.";
    };
    return null;
}

function validateMaterial($materiales, PDO $pdo) {
    if (!is_array($materiales)){
        return "Formato de materiales inválido.";
    }
    if (count($materiales) < 2){
        return "Debe seleccionar al menos dos materiales para el producto.";
    };
    $result = $pdo->query("SELECT id FROM materiales");
    $materiales_validos = $result->fetchAll(PDO::FETCH_COLUMN);
    $materiales_no_validos = [];
    foreach ($materiales as $material) {
        if (!in_array($material, $materiales_validos)){
            $materiales_no_validos[] = $material;
        };
    };
    if (!empty($materiales_no_validos)) {
        return "Los materiales seleccionados no son válidos: " . implode(', ', $materiales_no_validos);
    }
    return null;
}

function validateDescripcion($descripcion) {
    if (empty($descripcion)){
       return "La descripción del producto no puede estar en blanco."; 
    };
    if (strlen($descripcion) <10 || strlen($descripcion) > 1000) {
        return "La descripción del producto debe tener entre 10 y 1000 caracteres.";
    };
    return null;
}