<?php
require 'bd.php';

$bodega_id = isset($_GET['bodega_id']) ? (int)$_GET['bodega_id'] : 0;

try {
    if ($bodega_id <= 0) {
        throw new Exception('bodega_id invalido o no proporcionado');
    }
    $result = $pdo->prepare("SELECT id, nombre FROM sucursales WHERE bodega_id = :bodega_id");
    $result->execute(['bodega_id' => $bodega_id]);
    $sucursales = $result->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($sucursales);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching sucursales: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}