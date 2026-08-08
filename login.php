<?php
session_start();

require "includes/database_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request.";
    exit;
}

$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($email === "" || $password === "") {
    echo "Please enter email and password.";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please enter a valid email address.";
    exit;
}

$query = "SELECT id, email, password, full_name
          FROM users
          WHERE email = ?";

$stmt = $conn->prepare($query);

if (!$stmt) {
    echo "Database error.";
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Email is not registered.";
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    echo "Incorrect password.";
    exit;
}

/* Login successful */

$_SESSION["user_id"] = $user["id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];

echo "Login successful! Welcome back, " . $user["full_name"];

$stmt->close();
$conn->close();
?>