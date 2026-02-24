<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$pairCode = isset($_GET['pair_code']) ? $db->real_escape_string($_GET['pair_code']) : '';

if (empty($pairCode)) {
    sendResponse(false, "Pair code required", null, 400);
}

$query = "SELECT m.*, u.name 
          FROM mood_entries m 
          JOIN users u ON m.user_id = u.id 
          WHERE u.pair_code = '$pairCode' 
          ORDER BY m.created_at DESC LIMIT 10";

$result = $db->query($query);
$moods = [];

while ($row = $result->fetch_assoc()) {
    $moods[] = [
        'id' => $row['id'],
        'userId' => $row['user_id'],
        'userName' => $row['name'],
        'mood' => $row['mood'],
        'note' => $row['note'],
        'timestamp' => $row['created_at']
    ];
}

sendResponse(true, "Recent moods retrieved", ['recent_moods' => $moods]);
?>