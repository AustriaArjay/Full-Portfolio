<?php
session_start();
include '../config/db.php'; // include DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF Protection
    if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    // Collect and sanitize inputs
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address.'); window.history.back();</script>";
        exit;
    }

    // Prepare and execute query securely
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    if (!$stmt) {
        error_log('Prepare failed: ' . $conn->error);
        header("Location: error_message.php?error=prepare");
        exit;
    }

    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: confirmation.php");
        exit;
    } else {
        error_log('Database Error: ' . $stmt->error);
        $stmt->close();
        $conn->close();
        header("Location: error_message.php?error=db");
        exit;
    }
}

// Always close connection safely at the end
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
