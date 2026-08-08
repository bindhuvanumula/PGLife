<?php
session_start();
header("Content-Type: application/json");
require "includes/database_connect.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => false,
        "message" => "Invalid request."
    ]);
    exit;
}
$email = isset($_POST["email"])
    ? trim($_POST["email"])
    : "";
$password = isset($_POST["password"])
    ? $_POST["password"]
    : "";
$full_name = isset($_POST["full_name"])
    ? trim($_POST["full_name"])
    : "";
$phone = isset($_POST["phone"])
    ? trim($_POST["phone"])
    : "";
$gender = isset($_POST["gender"])
    ? trim($_POST["gender"])
    : "";
$college_name = isset($_POST["college_name"])
    ? trim($_POST["college_name"])
    : "";
if (
    $email === "" ||
    $password === "" ||
    $full_name === "" ||
    $phone === "" ||
    $gender === "" ||
    $college_name === ""
) {
    echo json_encode([
        "status" => false,
        "message" => "Please fill in all required fields."
    ]);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => false,
        "message" => "Please enter a valid email address."
    ]);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode([
        "status" => false,
        "message" => "Password must be at least 6 characters."
    ]);
    exit;
}
if ($gender !== "male" && $gender !== "female") {
    echo json_encode([
        "status" => false,
        "message" => "Please select a valid gender."
    ]);
    exit;
}
$check_query = "SELECT id FROM users WHERE email = ?";
$check_stmt = $conn->prepare($check_query);
if (!$check_stmt) {
    echo json_encode([
        "status" => false,
        "message" => "Database error. Please try again."
    ]);
    exit;
}
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
if ($check_result->num_rows > 0) {
    echo json_encode([
        "status" => false,
        "message" => "This email is already registered. Please log in."
    ]);
    $check_stmt->close();
    exit;
}
$check_stmt->close();
$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);
$insert_query = "
    INSERT INTO users
    (
        email,
        password,
        full_name,
        phone,
        gender,
        college_name
    )
    VALUES
    (?, ?, ?, ?, ?, ?)
";
$insert_stmt = $conn->prepare($insert_query);
if (!$insert_stmt) {
    echo json_encode([
        "status" => false,
        "message" => "Database error. Please try again."
    ]);
    exit;
}
$insert_stmt->bind_param(
    "ssssss",
    $email,
    $hashed_password,
    $full_name,
    $phone,
    $gender,
    $college_name
);
if ($insert_stmt->execute()) {
    $_SESSION["user_id"] = $conn->insert_id;
    $_SESSION["full_name"] = $full_name;
    $_SESSION["email"] = $email;
    echo json_encode([
        "status" => true,
        "message" => "Signup successful! Welcome to PGLife."
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Could not create your account. Please try again."
    ]);
}
$insert_stmt->close();
$conn->close();
?>