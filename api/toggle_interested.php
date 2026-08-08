<?php
session_start();
header("Content-Type: application/json");
require "../includes/database_connect.php";

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["status" => false, "message" => "Please log in to shortlist a property."]);
    exit;
}

$property_id = filter_input(INPUT_POST, "property_id", FILTER_VALIDATE_INT);
if (!$property_id) {
    http_response_code(422);
    echo json_encode(["status" => false, "message" => "Invalid property."]);
    exit;
}

$user_id = (int) $_SESSION["user_id"];
$check = mysqli_prepare($conn, "SELECT id FROM interested_users_properties WHERE user_id = ? AND property_id = ?");
mysqli_stmt_bind_param($check, "ii", $user_id, $property_id);
mysqli_stmt_execute($check);
$exists = mysqli_num_rows(mysqli_stmt_get_result($check)) > 0;

$sql = $exists
    ? "DELETE FROM interested_users_properties WHERE user_id = ? AND property_id = ?"
    : "INSERT INTO interested_users_properties (user_id, property_id) VALUES (?, ?)";
$statement = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($statement, "ii", $user_id, $property_id);

if (!mysqli_stmt_execute($statement)) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Unable to update shortlist."]);
    exit;
}

$count_statement = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM interested_users_properties WHERE property_id = ?");
mysqli_stmt_bind_param($count_statement, "i", $property_id);
mysqli_stmt_execute($count_statement);
$count = mysqli_fetch_assoc(mysqli_stmt_get_result($count_statement));
echo json_encode(["status" => true, "is_interested" => !$exists, "interested_count" => (int) $count["total"]]);
