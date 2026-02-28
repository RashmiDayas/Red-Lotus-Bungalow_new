<?php

// Add this line immediately:
//error_reporting(0); 

header('Content-Type: application/json');
require_once '../config/database.php';


// api/booking.php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once 'mailer.php'; // Include the email helper

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method Not Allowed"]);
    exit;
}

/// New Code (Safely checks if data exists):
 $jsonInput = file_get_contents('php://input');
 $data = json_decode($jsonInput, true);

// If data is missing, stop and show error
if (!$data) {
    echo json_encode(["success" => false, "message" => "No data received from frontend"]);
    exit;
}
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid Data Received"]);
    exit;
}

try {
    // 1. Save to Database
    // We include 'email' because we added it to the form
    $sql = "INSERT INTO bookings (room_id, room_name, full_name, email, phone, guests, check_in, check_out) 
            VALUES (:room_id, :room_name, :full_name, :email, :phone, :guests, :check_in, :check_out)";
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':room_id'   => $data['roomId'],
        ':room_name' => $data['roomName'],
        ':full_name' => $data['name'],
        ':email'     => $data['email'],
        ':phone'     => $data['phone'],
        ':guests'    => $data['guests'],
        ':check_in'  => $data['checkIn'],
        ':check_out' => $data['checkOut']
    ]);

    // 2. Get Room Details for the Email
    $roomStmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $roomStmt->execute([$data['roomId']]);
    $roomData = $roomStmt->fetch();

    // Decode images for the email (optional, if you want to show an image in email)
    $roomData['images'] = json_decode($roomData['images_json'], true);

    // 3. Send Emails
// $emailResult = sendBookingEmails($data, $roomData);
$emailResult = "Skipped for testing"; // Fake success

    if ($emailResult === true) {
        echo json_encode(["success" => true, "message" => "Booking Saved & Emails Sent Successfully"]);
    } else {
        // If email fails, we still saved the booking, so return success but with a warning
        echo json_encode(["success" => true, "message" => "Booking Saved (Warning: Email failed - " . $emailResult . ")"]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>