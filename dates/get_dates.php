<?php
require_once '../config/database.php';
require_once '../utils/functions.php'; 
$database = new Database();
$db = $database->getConnection();

$pairCode = isset($_GET['pair_code']) ? $db->real_escape_string($_GET['pair_code']) : '';

if (empty($pairCode)) {
    sendResponse(false, "Pair code required", null, 400);
}

$query = "SELECT * FROM important_dates WHERE pair_code = '$pairCode' ORDER BY date ASC";

$result = $db->query($query);
$dates = [];

while ($row = $result->fetch_assoc()) {
    $dates[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'date' => $row['date'],
        'type' => $row['type'],
        'reminder' => (bool)$row['reminder'],
        'repeatYearly' => (bool)$row['repeat_yearly']
    ];
}

sendResponse(true, "Dates retrieved", ['dates' => $dates]);
?>