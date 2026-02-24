<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->note_id)) {
    sendResponse(false, "Note ID required", null, 400);
}

$noteId = $db->real_escape_string($data->note_id);

$query = "UPDATE notes SET is_read = TRUE WHERE id = '$noteId'";

if ($db->query($query)) {
    sendResponse(true, "Note marked as read", null);
} else {
    sendResponse(false, "Failed to mark note", null, 500);
}
?>