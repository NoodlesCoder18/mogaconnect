<?php
function generatePairCode() {
    return 'LOVE' . rand(100, 999);
}

function validatePairCode($code) {
    return preg_match('/^LOVE\d{3}$/', $code);
}

function sendResponse($success, $message, $data = null, $status = 200) {
    http_response_code($status);
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit();
}
?>