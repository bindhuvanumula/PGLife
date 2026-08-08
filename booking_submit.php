<?php

header("Content-Type: application/json");
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => false,
        "message" => "Please log in before booking a property."
    ]);
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? (int) $_POST['property_id'] : 0;
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$move_in_date = $_POST['move_in_date'] ?? '';

if ($name === '' || $phone === '' || $move_in_date === '' || $property_id <= 0) {
    echo json_encode([
        "status" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo json_encode([
        "status" => false,
        "message" => "Enter a valid 10-digit phone number."
    ]);
    exit;
}

$date = DateTime::createFromFormat('Y-m-d', $move_in_date);
if (!$date || $date->format('Y-m-d') !== $move_in_date) {
    echo json_encode([
        "status" => false,
        "message" => "Enter a valid move-in date."
    ]);
    exit;
}

$property_check = mysqli_prepare($conn, "SELECT id FROM properties WHERE id = ?");
mysqli_stmt_bind_param($property_check, "i", $property_id);
mysqli_stmt_execute($property_check);
$property_result = mysqli_stmt_get_result($property_check);

if (mysqli_num_rows($property_result) !== 1) {
    echo json_encode([
        "status" => false,
        "message" => "Property not found."
    ]);
    exit;
}

$statement = mysqli_prepare(
    $conn,
    "INSERT INTO bookings (user_id, property_id, name, phone, move_in_date)
     VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($statement, "iisss", $user_id, $property_id, $name, $phone, $move_in_date);

if (mysqli_stmt_execute($statement)) {

    echo json_encode([
        "status" => true,
        "message" => "Booking request submitted successfully!"
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => "Booking could not be saved. Please try again."
    ]);
}

mysqli_stmt_close($statement);
mysqli_close($conn);

?>
