<?php
require 'bd.php';

try {
    $result = $pdo->query("SELECT id, nombre FROM bodegas");
    $bodegas = $result->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($bodegas);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching bodegas: ' . $e->getMessage()]);
}
