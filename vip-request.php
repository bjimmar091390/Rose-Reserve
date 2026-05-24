<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => 'Invalid request.']);
  exit;
}

function clean_field($value) {
  return trim(str_replace(["\r", "\n"], ' ', (string) $value));
}

$name = clean_field($input['name'] ?? '');
$phone = clean_field($input['phone'] ?? '');
$email = filter_var(clean_field($input['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$date = clean_field($input['date'] ?? '');
$people = clean_field($input['people'] ?? '');
$time = clean_field($input['time'] ?? '');
$membership = clean_field($input['membership'] ?? 'Not selected');
$description = trim((string) ($input['description'] ?? ''));

if ($name === '' || $phone === '' || !$email || $date === '' || $people === '' || $time === '' || $description === '') {
  http_response_code(422);
  echo json_encode(['ok' => false, 'message' => 'Please complete every field.']);
  exit;
}

$to = 'rosereservelounge@gmail.com';
$subject = 'VIP Event Request - Rose Reserve Lounge';
$message = implode("\n", [
  'VIP Event Request',
  '',
  'Name: ' . $name,
  'Phone Number: ' . $phone,
  'Email Address: ' . $email,
  'Membership Interest: ' . $membership,
  'Date of Event: ' . $date,
  'How Many People: ' . $people,
  'Time: ' . $time,
  '',
  'Description of Event:',
  $description
]);

$headers = [
  'From: Rose Reserve Website <no-reply@rosereservelounge.com>',
  'Reply-To: ' . $name . ' <' . $email . '>',
  'Content-Type: text/plain; charset=UTF-8'
];

if (!mail($to, $subject, $message, implode("\r\n", $headers))) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'message' => 'Email could not be sent.']);
  exit;
}

echo json_encode(['ok' => true]);
