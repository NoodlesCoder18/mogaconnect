<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$pairCode = isset($_GET['pair_code']) ? $db->real_escape_string($_GET['pair_code']) : '';

if (empty($pairCode)) {
    sendResponse(false, "Pair code required", null, 400);
}

$query = "SELECT t.*, u.name as created_by_name 
          FROM todo t
          JOIN users u ON t.created_by = u.id
          WHERE t.pair_code = '$pairCode'
          ORDER BY t.completed ASC, t.due_date ASC, t.created_at DESC";

$result = $db->query($query);
$todos = [];

while ($row = $result->fetch_assoc()) {
    $todos[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'completed' => (bool)$row['completed'],
        'assignedTo' => $row['assigned_to'],
        'dueDate' => $row['due_date'],
        'createdAt' => $row['created_at']
    ];
}

sendResponse(true, "Todos retrieved", ['todos' => $todos]);
?>