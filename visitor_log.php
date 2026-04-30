<?php
$logFile = __DIR__ . "/logs/visitors.txt";

// Get public IP
$ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];

// Validate public IP (exclude private/reserved)
if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
    exit("Invalid IP");
}

// Date and time
$date = date("Y-m-d");
$time = date("H:i:s");

// Get POST data from JS
$browser = $_POST['browser'] ?? 'Unknown';
$language = $_POST['language'] ?? 'Unknown';
$resolution = $_POST['resolution'] ?? 'Unknown';
$timezone = $_POST['timezone'] ?? 'Unknown';

// Load existing log entries
$logEntries = file_exists($logFile) ? file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$alreadyLogged = false;

// Uniqueness check: IP + Browser + Resolution + Date
foreach ($logEntries as $entry) {
    $parts = explode(" | ", $entry);
    if (count($parts) >= 7) {
        [$loggedIp, $loggedDate, , $loggedBrowser, , $loggedResolution] = array_map('trim', $parts);

        if (
            $loggedIp === $ip &&
            $loggedBrowser === $browser &&
            $loggedResolution === $resolution &&
            $loggedDate === $date
        ) {
            $alreadyLogged = true;
            break;
        }
    }
}

// If not already logged, write to file
if (!$alreadyLogged) {
    $entry = "$ip | $date | $time | $browser | $language | $resolution | $timezone" . PHP_EOL;
    file_put_contents($logFile, $entry, FILE_APPEND);
    $logEntries[] = trim($entry);
}

// Return visitor count
echo " ".count($logEntries);
?>
