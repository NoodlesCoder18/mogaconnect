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

$today = date('Y-m-d');

// Get partner's mood
$query = "SELECT m.*, u.name 
          FROM mood_entries m 
          JOIN users u ON m.user_id = u.id 
          WHERE u.pair_code = '$pairCode' 
          AND u.id != '$userId'
          AND DATE(m.created_at) = '$today'
          ORDER BY m.created_at DESC LIMIT 1";

$result = $db->query($query);

if ($row = $result->fetch_assoc()) {
    sendResponse(true, "Partner mood found", [
        'partner_mood' => [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'mood' => $row['mood'],
            'note' => $row['note'],
            'name' => $row['name'],
            'timestamp' => $row['created_at']
        ]
    ]);
} else {
    sendResponse(true, "No mood found", ['partner_mood' => null]);
}
?>