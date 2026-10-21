<?php

header('Content-Type: application/json');

$to_email = "isaacisack2@gmail.com";

function respond($success, $message) {
    echo json_encode(["success" => $success, "message" => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, "Method not allowed.");
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// --- Validation ---
if ($name === '' || $email === '' || $message === '') {
    respond(false, "Please Fill your details.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, "Email is not valid.");
}

if (strlen($message) > 3000) {
    respond(false, "Message is too large");
}

// Basic sanitization for header injection protection
$name = str_replace(["\r", "\n"], '', $name);
$email = str_replace(["\r", "\n"], '', $email);

$subject = "New portfolio message from - $name";
$body = "Jina: $name\nEmail: $email\n\nUjumbe:\n$message";
$headers = "From: no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n";
$headers .= "Reply-To: $email\r\n";

// Note: mail() inahitaji server yenye mail transport (SMTP) iliyowekwa vizuri.
// Kwa local testing, tumia logging fallback hapa chini badala ya mail().
$sent = false;
if (function_exists('mail')) {
    $sent = @mail($to_email, $subject, $body, $headers);
}

if (!$sent) {
    // Fallback: hifadhi ujumbe kwenye faili la local kwa testing
    $log = date('Y-m-d H:i:s') . " | $name | $email | $message\n---\n";
    @file_put_contents(__DIR__ . '/messages.log', $log, FILE_APPEND);
}

respond(true, "Message Sent Successfull. Thanks " . htmlspecialchars($name) . "!");
