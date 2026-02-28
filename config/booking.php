<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require_once '../config/database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method Not Allowed"]);
    exit;
}

// Get JSON input from fetch()
 $data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid Data"]);
    exit;
}

try {
    $sql = "INSERT INTO bookings (room_id, room_name, full_name, phone, guests, check_in, check_out) 
            VALUES (:room_id, :room_name, :full_name, :phone, :guests, :check_in, :check_out)";
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':room_id'   => $data['roomId'],
        ':room_name' => $data['roomName'],
        ':full_name' => $data['name'],
        ':phone'     => $data['phone'],
        ':guests'    => $data['guests'],
        ':check_in'  => $data['checkIn'],
        ':check_out' => $data['checkOut']
    ]);

    echo json_encode(["success" => true, "message" => "Booking Saved Successfully"]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>