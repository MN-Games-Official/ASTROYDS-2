<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/submit_storage.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Validate CSRF Token
$token = $_POST['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']);
    exit;
}

// Basic Rate Limiting (IP-based)
$ip = $_SERVER['REMOTE_ADDR'];
$rateLimitFile = __DIR__ . '/../../data/ratelimit.json';
$rateLimitData = [];
if (file_exists($rateLimitFile)) {
    $rateLimitData = json_decode(file_get_contents($rateLimitFile), true) ?: [];
}
$now = time();
$requestsFromIp = 0;
foreach ($rateLimitData as $time => $ips) {
    if ($now - $time > 3600) { // Keep last hour
        unset($rateLimitData[$time]);
        continue;
    }
    if (in_array($ip, $ips)) {
        $requestsFromIp++;
    }
}
if ($requestsFromIp > 10) { // Limit: 10 requests per hour
    http_response_code(429);
    echo json_encode(['status' => 'error', 'message' => 'Too many requests. Please try again later.']);
    exit;
}
$rateLimitData[$now][] = $ip;
if (!is_dir(dirname($rateLimitFile))) {
    mkdir(dirname($rateLimitFile), 0755, true);
}
file_put_contents($rateLimitFile, json_encode($rateLimitData));

// Sanitize and validate input
$name = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING);
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$company = filter_var($_POST['company'] ?? '', FILTER_SANITIZE_STRING);
$role = filter_var($_POST['role'] ?? '', FILTER_SANITIZE_STRING);
$message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING);
$consent = isset($_POST['consent']) && $_POST['consent'] === 'on';

if (empty($name) || empty($email) || empty($message) || !$consent) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields or consent not given.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
    exit;
}

// Prepare data for storage
$submissionData = [
    'date' => date('Y-m-d H:i:s'),
    'ip' => $ip,
    'name' => $name,
    'email' => $email,
    'company' => $company,
    'role' => $role,
    'message' => $message,
    'consent' => $consent ? 'Yes' : 'No'
];

// Store data
$storageSuccess = storeSubmission($submissionData);

if ($storageSuccess) {
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Submission received successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Internal server error while saving submission.']);
}
