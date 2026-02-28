<?php
// Add this line immediately:
error_reporting(0); 

header('Content-Type: application/json');
require_once '../config/database.php';


// api/mailer.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

function sendBookingEmails($guestData, $roomData) {
    $mail = new PHPMailer(true);

    try {
        // ==========================================
        // CONFIGURATION
        // ==========================================
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // REPLACE THESE WITH YOUR DETAILS
        $mail->Username   = 'YOUR_EMAIL@gmail.com'; 
        $mail->Password   = 'YOUR_APP_PASSWORD'; 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ==========================================
        // EMAIL 1: TO THE GUEST (Receipt)
        // ==========================================
        $mail->setFrom('YOUR_EMAIL@gmail.com', 'Red Lotus Bungalow');
        $mail->addAddress($guestData['email'], $guestData['name']); 
        $mail->addReplyTo('YOUR_EMAIL@gmail.com', 'Information');

        $mail->isHTML(true);
        $mail->Subject = 'Booking Request Received - Red Lotus Bungalow';

        // First Image (if exists)
        $firstImage = isset($roomData['images'][0]) ? $roomData['images'][0] : '';

        $body = "
        <div style='font-family: Helvetica, Arial, sans-serif; background-color: #0F0F0F; padding: 40px;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #1A1A1A; border: 1px solid #333; padding: 0; border-radius: 8px; overflow: hidden;'>
                
                <!-- Header Image -->
                <div style='background-color: #9B1B30; padding: 20px; text-align: center;'>
                    <h1 style='color: #D4AF37; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px;'>Red Lotus Bungalow</h1>
                </div>

                <div style='padding: 30px; color: #ccc;'>
                    <p>Dear <strong style='color: #fff;'>{$guestData['name']}</strong>,</p>
                    <p>Thank you for choosing us. We have received your booking request for the <strong style='color: #D4AF37;'>{$roomData['title']}</strong>.</p>
                    
                    <div style='background-color: #252525; padding: 20px; border-left: 4px solid #9B1B30; margin: 25px 0;'>
                        <p style='margin: 5px 0; font-size: 14px;'><strong>Room:</strong> {$roomData['title']}</p>
                        <p style='margin: 5px 0; font-size: 14px;'><strong>Check In:</strong> {$guestData['checkIn']}</p>
                        <p style='margin: 5px 0; font-size: 14px;'><strong>Check Out:</strong> {$guestData['checkOut']}</p>
                        <p style='margin: 5px 0; font-size: 14px;'><strong>Guests:</strong> {$guestData['guests']}</p>
                        <p style='margin: 5px 0; font-size: 14px;'><strong>Price:</strong> {$roomData['price']}</p>
                    </div>
                    
                    <p style='font-size: 14px;'>We will contact you shortly at <strong style='color: #fff;'>{$guestData['phone']}</strong> to confirm availability.</p>
                </div>

                <div style='background-color: #111; padding: 20px; text-align: center; border-top: 1px solid #333;'>
                    <p style='margin: 0; color: #666; font-size: 12px;'>No 166/8, Lady Maccullums Drive, Nuwara Eliya</p>
                    <p style='margin: 5px 0 0 0; color: #D4AF37; font-size: 12px;'>+94 71 811 18 05</p>
                </div>
            </div>
        </div>
        ";

        $mail->Body = $body;
        $mail->send();

        // ==========================================
        // EMAIL 2: TO THE ADMIN (Notification)
        // ==========================================
        $adminMail = new PHPMailer(true);
        $adminMail->isSMTP();
        $adminMail->Host = 'smtp.gmail.com';
        $adminMail->SMTPAuth = true;
        $adminMail->Username = 'YOUR_EMAIL@gmail.com';
        $adminMail->Password = 'YOUR_APP_PASSWORD';
        $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $adminMail->Port = 587;
        
        $adminMail->setFrom('YOUR_EMAIL@gmail.com', 'Red Lotus System');
        $adminMail->addAddress('YOUR_EMAIL@gmail.com'); // Send to yourself
        
        $adminMail->isHTML(true);
        $adminMail->Subject = "NEW BOOKING: {$guestData['name']}";

        $adminBody = "
        <div style='font-family: sans-serif; padding: 20px;'>
            <h2 style='color: #9B1B30;'>New Booking Alert!</h2>
            <ul>
                <li><strong>Name:</strong> {$guestData['name']} ({$guestData['email']})</li>
                <li><strong>Phone:</strong> {$guestData['phone']}</li>
                <li><strong>Room:</strong> {$roomData['title']}</li>
                <li><strong>Dates:</strong> {$guestData['checkIn']} to {$guestData['checkOut']}</li>
            </ul>
            <p>Please check the Admin Panel to confirm.</p>
        </div>
        ";
        
        $adminMail->Body = $adminBody;
        $adminMail->send();

        return true;

    } catch (Exception $e) {
        return "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>