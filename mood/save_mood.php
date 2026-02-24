<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id) || !isset($data->mood)) {
    sendResponse(false, "User ID and mood required", null, 400);
}

$userId = $db->real_escape_string($data->user_id);
$mood = $db->real_escape_string($data->mood);
$note = isset($data->note) ? $db->real_escape_string($data->note) : null;
$today = date('Y-m-d');

// Check if already checked in today
$checkQuery = "SELECT id FROM mood_entries WHERE user_id = '$userId' AND DATE(created_at) = '$today'";
$checkResult = $db->query($checkQuery);

if ($checkResult->num_rows > 0) {
    // Update existing
    $query = "UPDATE mood_entries SET mood = '$mood', note = " . ($note ? "'$note'" : "NULL") . " 
              WHERE user_id = '$userId' AND DATE(created_at) = '$today'";
    
    if ($db->query($query)) {
        // Get the updated record
        $selectQuery = "SELECT * FROM mood_entries WHERE user_id = '$userId' AND DATE(created_at) = '$today'";
        $result = $db->query($selectQuery);
        $savedMood = $result->fetch_assoc();
        
        sendResponse(true, "Mood updated successfully", [
            'id' => $savedMood['id'],
            'user_id' => $savedMood['user_id'],
            'mood' => $savedMood['mood'],
            'note' => $savedMood['note'],
            'created_at' => $savedMood['created_at']
        ]);
    } else {
        sendResponse(false, "Failed to update mood", null, 500);
    }
    
} else {
    // Insert new
    $query = "INSERT INTO mood_entries (user_id, mood, note) VALUES ('$userId', '$mood', " . ($note ? "'$note'" : "NULL") . ")";
    
    if ($db->query($query)) {
        $moodId = $db->insert_id;
        
        // Get the inserted record
        $selectQuery = "SELECT * FROM mood_entries WHERE id = '$moodId'";
        $result = $db->query($selectQuery);
        $savedMood = $result->fetch_assoc();
        
        sendResponse(true, "Mood saved successfully", [
            'id' => $savedMood['id'],
            'user_id' => $savedMood['user_id'],
            'mood' => $savedMood['mood'],
            'note' => $savedMood['note'],
            'created_at' => $savedMood['created_at']
        ], 201);
    } else {
        sendResponse(false, "Failed to save mood", null, 500);
    }
}
?>