<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->pair_code) || !isset($data->user_id) || !isset($data->title) || !isset($data->date)) {
    sendResponse(false, "Missing required fields", null, 400);
}

$pairCode = $db->real_escape_string($data->pair_code);
$userId = $db->real_escape_string($data->user_id);
$title = $db->real_escape_string($data->title);
$date = $db->real_escape_string($data->date);
$type = isset($data->type) ? $db->real_escape_string($data->type) : 'other';
$reminder = isset($data->reminder) ? ($data->reminder ? 1 : 0) : 0;
$repeatYearly = isset($data->repeatYearly) ? ($data->repeatYearly ? 1 : 0) : 0;

$query = "INSERT INTO important_dates (pair_code, title, date, type, reminder, repeat_yearly, created_by) 
          VALUES ('$pairCode', '$title', '$date', '$type', '$reminder', '$repeatYearly', '$userId')";

if ($db->query($query)) {
    $dateId = $db->insert_id;
    sendResponse(true, "Date added successfully", ['id' => $dateId], 201);
} else {
    sendResponse(false, "Failed to add date", null, 500);
}
?>