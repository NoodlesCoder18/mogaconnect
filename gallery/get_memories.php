<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$pairCode = isset($_GET['pair_code']) ? $db->real_escape_string($_GET['pair_code']) : '';

if (empty($pairCode)) {
    sendResponse(false, "Pair code required", null, 400);
}

$query = "SELECT m.*, u.name as uploaded_by_name 
          FROM memories m
          JOIN users u ON m.uploaded_by = u.id
          WHERE m.pair_code = '$pairCode'
          ORDER BY m.created_at DESC";

$result = $db->query($query);
$memories = [];

while ($row = $result->fetch_assoc()) {
    $memories[] = [
        'id' => $row['id'],
        'type' => $row['type'],
        'url' => $row['url'],
        'caption' => $row['caption'],
        'uploadedBy' => $row['uploaded_by_name'],
        'createdAt' => $row['created_at']
    ];
}

sendResponse(true, "Memories retrieved", ['memories' => $memories]);
?>