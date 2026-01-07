<?php
require 'bd.php';

try {
    $result = $pdo->query("SELECT id, codigo FROM monedas");
    $monedas = $result->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($monedas);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching monedas: ' . $e->getMessage()]);
}
