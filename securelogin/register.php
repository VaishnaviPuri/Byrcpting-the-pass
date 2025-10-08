<?php
// show errors while testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Send form data via POST.');
}

$username = trim($_POST['username'] ?? '');
$passwordPlain = $_POST['password'] ?? '';

// Basic validation
if (strlen($username) < 3 || strlen($passwordPlain) < 6) {
    die('Username min 3 chars and password min 6 chars.');
}

// 1) Create bcrypt hash (PHP handles the salt)
$options = ['cost' => 12]; // optional: controls hashing work factor
$passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT, $options);

// 2) Save to DB using prepared statement
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("ss", $username, $passwordHash);

if ($stmt->execute()) {
    echo "Registration successful! <a href='public/login.html'>Login here</a>";
} else {
    // likely duplicate username
    echo "Error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
