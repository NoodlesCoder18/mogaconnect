<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->pair_code) || !isset($data->user_id) || !isset($data->title)) {
    sendResponse(false, "Missing required fields", null, 400);
}

$pairCode = $db->real_escape_string($data->pair_code);
$userId = $db->real_escape_string($data->user_id);
$title = $db->real_escape_string($data->title);
$assignedTo = isset($data->assignedTo) ? $db->real_escape_string($data->assignedTo) : 'both';
$dueDate = isset($data->dueDate) ? $db->real_escape_string($data->dueDate) : null;

$query = "INSERT INTO todo (pair_code, title, assigned_to, due_date, created_by) 
          VALUES ('$pairCode', '$title', '$assignedTo', " . ($dueDate ? "'$dueDate'" : "NULL") . ", '$userId')";

if ($db->query($query)) {
    $todoId = $db->insert_id;
    sendResponse(true, "Todo added successfully", ['id' => $todoId], 201);
} else {
    sendResponse(false, "Failed to add todo", null, 500);
}
?>