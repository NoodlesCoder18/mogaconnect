<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 

$database = new Database();
$db = $database->getConnection();

$pairCode = isset($_GET['pair_code']) ? $db->real_escape_string($_GET['pair_code']) : '';
$userId = isset($_GET['user_id']) ? $db->real_escape_string($_GET['user_id']) : '';

if (empty($pairCode)) {
    sendResponse(false, "Pair code required", null, 400);
}

$query = "SELECT n.*, u.name as user_name 
          FROM notes n 
          JOIN users u ON n.user_id = u.id 
          WHERE n.pair_code = '$pairCode' 
          ORDER BY n.created_at ASC";

$result = $db->query($query);
$notes = [];

while ($row = $result->fetch_assoc()) {
    $notes[] = [
        'id' => $row['id'],
        'userId' => $row['user_id'],
        'userName' => $row['user_name'],
        'content' => $row['content'],
        'timestamp' => $row['created_at'],
        'type' => 'text',
        'is_read' => (bool)$row['is_read']
    ];
}

sendResponse(true, "Notes retrieved", ['notes' => $notes]);
?>