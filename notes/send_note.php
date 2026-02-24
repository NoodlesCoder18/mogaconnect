<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->pair_code) || !isset($data->user_id) || !isset($data->content)) {
    sendResponse(false, "Missing required fields", null, 400);
}

$pairCode = $db->real_escape_string($data->pair_code);
$userId = $db->real_escape_string($data->user_id);
$content = $db->real_escape_string($data->content);

$query = "INSERT INTO notes (pair_code, user_id, content) VALUES ('$pairCode', '$userId', '$content')";

if ($db->query($query)) {
    $noteId = $db->insert_id;
    sendResponse(true, "Note sent successfully", ['id' => $noteId], 201);
} else {
    sendResponse(false, "Failed to send note", null, 500);
}
?>