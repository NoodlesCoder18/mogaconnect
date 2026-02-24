<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->pairCode) || !isset($data->yourName)) {
    sendResponse(false, "Pair code and name are required", null, 400);
}

$pairCode = $db->real_escape_string($data->pairCode);
$yourName = $db->real_escape_string($data->yourName);

// Check if pair exists
$pairQuery = "SELECT * FROM pairs WHERE pair_code = '$pairCode'";
$pairResult = $db->query($pairQuery);

if ($pairResult->num_rows == 0) {
    sendResponse(false, "Pair not found", null, 404);
}

$pair = $pairResult->fetch_assoc();

// Check if this person is already in the pair
$checkUser = "SELECT id FROM users WHERE pair_code = '$pairCode' AND name = '$yourName'";
$userCheck = $db->query($checkUser);

if ($userCheck->num_rows > 0) {
    $existingUser = $userCheck->fetch_assoc();
    sendResponse(true, "Welcome back!", [
        'user_id' => $existingUser['id'],
        'pair_code' => $pairCode,
        'your_name' => $yourName,
        'partner_name' => ($pair['partner1_name'] == $yourName) ? $pair['partner2_name'] : $pair['partner1_name']
    ]);
    return;
}

// Check if pair already has two users
$userQuery = "SELECT COUNT(*) as count FROM users WHERE pair_code = '$pairCode'";
$userCount = $db->query($userQuery)->fetch_assoc()['count'];

if ($userCount >= 2) {
    sendResponse(false, "This pair is already full", null, 400);
}

// Check if the name matches either partner name in the pair
if ($yourName != $pair['partner1_name'] && $yourName != $pair['partner2_name']) {
    sendResponse(false, "Name does not match any partner in this pair", null, 400);
}

// Create user
$insertUser = "INSERT INTO users (name, pair_code, is_creator) 
               VALUES ('$yourName', '$pairCode', FALSE)";

if ($db->query($insertUser)) {
    $userId = $db->insert_id;
    
    // Determine partner name
    $partnerName = ($yourName == $pair['partner1_name']) ? $pair['partner2_name'] : $pair['partner1_name'];
    
    sendResponse(true, "Joined pair successfully", [
        'user_id' => $userId,
        'pair_code' => $pairCode,
        'your_name' => $yourName,
        'partner_name' => $partnerName
    ]);
} else {
    sendResponse(false, "Failed to join pair", null, 500);
}
?>