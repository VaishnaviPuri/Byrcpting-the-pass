<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Send form data via POST.');
}

$username = trim($_POST['username'] ?? '');
$passwordPlain = $_POST['password'] ?? '';

// Fetch stored hash
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($passwordHashFromDb);

if ($stmt->fetch()) {
    // Verify the plain password against the stored bcrypt hash
    if (password_verify($passwordPlain, $passwordHashFromDb)) {
        // Optional: rehash if cost changed
        $options = ['cost' => 12];
        if (password_needs_rehash($passwordHashFromDb, PASSWORD_BCRYPT, $options)) {
            $newHash = password_hash($passwordPlain, PASSWORD_BCRYPT, $options);
            $upd = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $upd->bind_param("ss", $newHash, $username);
            $upd->execute();
            $upd->close();
        }

        // login success
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
} else {
    echo "Invalid username or password.";
}

$stmt->close();
$conn->close();
?>
