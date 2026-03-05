<?php

require "dbconnection.php";

$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    die("Please provide both email and password.");
}

// Prepare statement
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email); // bind email as string
$stmt->execute();

$result = $stmt->get_result();
$user   = $result->fetch_assoc();

if ($user && $password === $user['password']) {
    // Redirect to home page
    header("Location: index.php");
    exit();
} else {
    echo "Login failed";
}

$stmt->close();
$conn->close();

?>
