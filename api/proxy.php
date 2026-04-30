<?php
require_once __DIR__ . "/../config/api_config.php";

// ======================
// Logging helper
// ======================
function logApiCall($message) {
    $logDir = __DIR__ . "/../logs";
    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }

    $logFile = $logDir . "/proxy-" . date("Y-m-d") . ".log";
    $entry = "[" . date("Y-m-d H:i:s") . "] " . $message . "\n";
    file_put_contents($logFile, $entry, FILE_APPEND);
}

// ======================
// Collect params
// ======================
$params = $_GET;
$params['api_key'] = API_KEY;

// Target API URL
$targetUrl = API_BASEURL . "api.php?" . http_build_query($params);

// ======================
// Setup request
// ======================
$options = [
    "http" => [
        "header" => "Authorization: Basic " . base64_encode(API_USERNAME . ":" . API_PASSWORD) . "\r\n" .
                    "Content-Type: application/json\r\n",
        "method" => $_SERVER['REQUEST_METHOD'],
        "ignore_errors" => true, // capture response body even on HTTP errors
    ]
];

// Forward request body for POST/PUT/DELETE
if (in_array($_SERVER['REQUEST_METHOD'], ["POST", "PUT", "DELETE"])) {
    $rawBody = file_get_contents("php://input");
    $options["http"]["content"] = $rawBody;
} else {
    $rawBody = null;
}

$context = stream_context_create($options);
$result  = @file_get_contents($targetUrl, false, $context);
$status  = $http_response_header[0] ?? "unknown";

// ======================
// Logging
// ======================
/*
logApiCall("Request: " . $_SERVER['REQUEST_METHOD'] . " " . $targetUrl);
if ($rawBody) {
    logApiCall("Payload: " . $rawBody);
}
logApiCall("Response Status: " . $status);
logApiCall("Response Body: " . ($result ?: "NO RESPONSE"));
logApiCall(str_repeat("-", 60));
*/

// ======================
// Return to frontend
// ======================
if ($result === FALSE) {
    http_response_code(500);
    echo json_encode([
        "resp_code" => "500",
        "message" => "Proxy error: Failed to reach API"
    ]);
    exit;
}

header("Content-Type: application/json");
echo $result;
