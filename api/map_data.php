<?php
require_once '../config/db.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, name, description, latitude, longitude, image_path FROM places");
    $places = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($places);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
