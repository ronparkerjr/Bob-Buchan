<?php
// Contact form handler for teachingbelievers.com.
// Sends submissions to Bob and Linda's inbox using the web server's mail.
// (Replaced FormSubmit on 2026-12-30 after formsubmit.co stopped resolving in DNS.)
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

// Honeypot: bots that fill the hidden field get a quiet success and no email.
if (!empty($data['_honey'])) {
    echo json_encode(['success' => true]);
    exit;
}

$name = trim((string)($data['name'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$topic = trim((string)($data['topic'] ?? ''));
$message = trim((string)($data['message'] ?? ''));

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please fill in your name, a valid email address, and a message.']);
    exit;
}

// Strip anything that could inject extra mail headers.
$name = str_replace(["\r", "\n"], ' ', $name);
$email = str_replace(["\r", "\n"], '', $email);
$topic = str_replace(["\r", "\n"], ' ', $topic);

$to = 'teachingbelievers@gmail.com';
$subject = 'New message from the Teaching Believers website';
if ($topic !== '') {
    $subject .= ' - ' . $topic;
}

$body = "Name: $name\n"
      . "Email: $email\n"
      . "Topic: " . ($topic !== '' ? $topic : '(none selected)') . "\n\n"
      . "Message:\n$message\n";

$headers = [
    'From: Teaching Believers Website <website@teachingbelievers.com>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
];

$sent = mail($to, $subject, $body, implode("\r\n", $headers));

if ($sent) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'The server could not send the message.']);
}
