<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->todo_id)) {
    sendResponse(false, "Todo ID required", null, 400);
}

$todoId = $db->real_escape_string($data->todo_id);

// First, get current status for response
$checkQuery = "SELECT completed FROM todo WHERE id = '$todoId'";
$checkResult = $db->query($checkQuery);
$currentStatus = $checkResult->fetch_assoc();

// Toggle the status
$query = "UPDATE todo SET completed = NOT completed WHERE id = '$todoId'";

if ($db->query($query)) {
    // Get the updated todo with all details
    $selectQuery = "SELECT t.*, u.name as created_by_name 
                    FROM todo t
                    JOIN users u ON t.created_by = u.id
                    WHERE t.id = '$todoId'";
    
    $result = $db->query($selectQuery);
    $updatedTodo = $result->fetch_assoc();
    
    sendResponse(true, "Todo toggled successfully", [
        'todo' => [
            'id' => $updatedTodo['id'],
            'title' => $updatedTodo['title'],
            'completed' => (bool)$updatedTodo['completed'],
            'assignedTo' => $updatedTodo['assigned_to'],
            'dueDate' => $updatedTodo['due_date'],
            'createdAt' => $updatedTodo['created_at'],
            'created_by_name' => $updatedTodo['created_by_name']
        ],
        'previous_status' => (bool)$currentStatus['completed']
    ]);
} else {
    sendResponse(false, "Failed to toggle todo: " . $db->error, null, 500);
}
?>