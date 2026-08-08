<?php
header("Content-Type: application/json");
require "../includes/database_connect.php";

$city_id = filter_input(INPUT_GET, "city_id", FILTER_VALIDATE_INT);
$gender = isset($_GET["gender"]) ? $_GET["gender"] : "";
$budget = filter_input(INPUT_GET, "budget", FILTER_VALIDATE_INT);

if (!$city_id || !in_array($gender, ["", "male", "female", "unisex"], true)) {
    http_response_code(422);
    echo json_encode(["status" => false, "message" => "Invalid filters."]);
    exit;
}

$sql = "SELECT id FROM properties WHERE city_id = ?";
$types = "i";
$parameters = [$city_id];
if ($gender !== "") { $sql .= " AND gender = ?"; $types .= "s"; $parameters[] = $gender; }
if ($budget) { $sql .= " AND rent <= ?"; $types .= "i"; $parameters[] = $budget; }

$statement = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($statement, $types, ...$parameters);
mysqli_stmt_execute($statement);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($statement), MYSQLI_ASSOC);
echo json_encode(["status" => true, "property_ids" => array_map("intval", array_column($rows, "id"))]);
