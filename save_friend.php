<?php
// Step 6: Accept friend details and store in a database

// Update these values according to your local database setup
$host = 'localhost';
$db   = 'portfolio';
$user = 'root';
$pass = '';

// Simple response helper
function send_response($ok, $message) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, 'Invalid request method');
}

$name    = isset($_POST['friendName'])   ? trim($_POST['friendName'])   : '';
$email   = isset($_POST['friendEmail'])  ? trim($_POST['friendEmail'])  : '';
$phone   = isset($_POST['friendPhone'])  ? trim($_POST['friendPhone'])  : '';
$college = isset($_POST['friendCollege'])? trim($_POST['friendCollege']): '';
$city    = isset($_POST['friendCity'])   ? trim($_POST['friendCity'])   : '';
$about   = isset($_POST['friendAbout'])  ? trim($_POST['friendAbout'])  : '';

if ($name === '' || $email === '') {
    send_response(false, 'Name and email are required');
}

// Connect to MySQL (using mysqli)
$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    send_response(false, 'Database connection failed: ' . $mysqli->connect_error);
}

// Ensure a table exists (friends)
$createSql = "CREATE TABLE IF NOT EXISTS friends (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NULL,
    college VARCHAR(255) NULL,
    city VARCHAR(255) NULL,
    about TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$mysqli->query($createSql);

$stmt = $mysqli->prepare('INSERT INTO friends (name, email, phone, college, city, about) VALUES (?, ?, ?, ?, ?, ?)');

if (!$stmt) {
    send_response(false, 'Prepare failed: ' . $mysqli->error);
}

$stmt->bind_param('ssssss', $name, $email, $phone, $college, $city, $about);

if (!$stmt->execute()) {
    send_response(false, 'Insert failed: ' . $stmt->error);
}

$stmt->close();
$mysqli->close();

send_response(true, 'Friend saved successfully');
