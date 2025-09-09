<?php
// WhatsApp Contact Form Handler
// This script receives form data and sends it to WhatsApp

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// Validate required fields
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'All fields are required']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email format']);
    exit;
}

// Your WhatsApp number (with country code, no + or spaces)
$whatsapp_number = "919425457293"; // Your number: +91 9425457293

// Format message for WhatsApp
$whatsapp_message = "🚀 *New Portfolio Contact*\n\n";
$whatsapp_message .= "👤 *Name:* $name\n";
$whatsapp_message .= "📧 *Email:* $email\n";
$whatsapp_message .= "📝 *Subject:* $subject\n\n";
$whatsapp_message .= "💬 *Message:*\n$message\n\n";
$whatsapp_message .= "⏰ *Time:* " . date('Y-m-d H:i:s') . "\n";

// Option 1: Using WhatsApp API (requires WhatsApp Business API)
// This is a basic example - you'll need to set up WhatsApp Business API
function sendToWhatsAppAPI($number, $message) {
    // You would need to implement WhatsApp Business API here
    // This is a placeholder for the actual API call
    return true;
}

// Option 2: Generate WhatsApp Web URL (simpler alternative)
$encoded_message = urlencode($whatsapp_message);
$whatsapp_url = "https://api.whatsapp.com/send?phone=$whatsapp_number&text=$encoded_message";

// For now, let's use email as backup and provide WhatsApp URL
$email_subject = "New Portfolio Contact from $name";
$email_body = "Name: $name\n";
$email_body .= "Email: $email\n";
$email_body .= "Subject: $subject\n\n";
$email_body .= "Message:\n$message\n\n";
$email_body .= "Time: " . date('Y-m-d H:i:s');

// Send email notification
$email_sent = mail('mohd.abdullah9425@gmail.com', $email_subject, $email_body);

// Log the contact for your records
$log_data = [
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

file_put_contents('contact_log.json', json_encode($log_data) . "\n", FILE_APPEND | LOCK_EX);

// Return success response
echo json_encode([
    'success' => true,
    'message' => 'Message sent successfully!',
    'whatsapp_url' => $whatsapp_url,
    'email_sent' => $email_sent
]);
?>
