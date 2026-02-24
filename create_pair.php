<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->yourName) || !isset($data->partnerName)) {
    sendResponse(false, "Your name and partner name are required", null, 400);
}

$yourName = $db->real_escape_string($data->yourName);
$partnerName = $db->real_escape_string($data->partnerName);

// Generate unique pair code
do {
    $pairCode = 'LOVE' . rand(100, 999);
    $check = $db->query("SELECT id FROM pairs WHERE pair_code = '$pairCode'");
} while ($check->num_rows > 0);

// Start transaction
$db->begin_transaction();

try {
    // 1. Create pair with BOTH names
    $pairQuery = "INSERT INTO pairs (pair_code, partner1_name, partner2_name) 
                  VALUES ('$pairCode', '$yourName', '$partnerName')";
    
    if (!$db->query($pairQuery)) {
        throw new Exception("Failed to create pair");
    }
    
    // 2. Create user for the creator
    $userQuery = "INSERT INTO users (name, pair_code, is_creator) 
                  VALUES ('$yourName', '$pairCode', TRUE)";
    
    if (!$db->query($userQuery)) {
        throw new Exception("Failed to create user");
    }
    
    $userId = $db->insert_id;
    
    // 3. Create user for the partner
    $partnerQuery = "INSERT INTO users (name, pair_code, is_creator) 
                     VALUES ('$partnerName', '$pairCode', FALSE)";
    
    if (!$db->query($partnerQuery)) {
        throw new Exception("Failed to create partner user");
    }
    
    $partnerId = $db->insert_id;
    
    // Commit transaction
    $db->commit();
    
    sendResponse(true, "Pair created successfully", [
        'pair_code' => $pairCode,
        'user_id' => $userId,
        'partner_id' => $partnerId,
        'your_name' => $yourName,
        'partner_name' => $partnerName
    ], 201);
    
} catch (Exception $e) {
    $db->rollback();
    sendResponse(false, $e->getMessage(), null, 500);
}
?>