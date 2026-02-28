<?php
// api/rooms.php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM rooms");
    $rooms = $stmt->fetchAll();

    // Loop through rooms to decode JSON data into Arrays for JavaScript
    foreach ($rooms as &$room) {
        // Decode Features JSON
        $room['features'] = json_decode($room['features'], true);
        if ($room['features'] === null) $room['features'] = [];

        // Decode Images JSON
        $room['images'] = json_decode($room['images_json'], true);
        if ($room['images'] === null) $room['images'] = [];
        
        // Remove the raw json column to keep data clean
        unset($room['images_json']); 
    }

    echo json_encode($rooms);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>