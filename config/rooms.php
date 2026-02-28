<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM rooms");
    $rooms = $stmt->fetchAll();

    // Decode JSON columns back to arrays for the frontend
    foreach ($rooms as &$room) {
        $room['features'] = json_decode($room['features'], true);
        $room['images'] = json_decode($room['images_json'], true);
        // Remove the raw json column to keep data clean
        unset($room['images_json']); 
    }

    echo json_encode($rooms);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>