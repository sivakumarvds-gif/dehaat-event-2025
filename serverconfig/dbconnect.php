<?php
require_once __DIR__ . '/loadenv.php';
ini_set('display_errors', 0); // Disable error display for users
ini_set('error_log', __DIR__ . '/error_log.log');
// ✅ Validate required environment variables
$requiredEnvVars = [
    'databaseHost_massspinwheel',
    'databaseName_massspinwheel',
    'databaseUser_massspinwheel',
    'databasePassword_massspinwheel'
];

foreach ($requiredEnvVars as $var) {
    if (getenv($var) === false) {  // check existence only
        error_log("❌ Missing environment variable: $var");
        http_response_code(500);
        die("Internal server error. Please try again later.");
    }
}

// ✅ Fetch environment variables
$host     = getenv('databaseHost_massspinwheel');
$dbName   = getenv('databaseName_massspinwheel');
$username = getenv('databaseUser_massspinwheel');
$password = getenv('databasePassword_massspinwheel');

try {
    // ✅ Use mysqli with error reporting enabled
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $username, $password, $dbName);

    // ✅ Always set charset to avoid security issues with multibyte characters
    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {
    // ✅ Log error but don't show sensitive details
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    die("Internal server error. Please try again later.");
}
//wadfmlmm_event_bajra
//Ei[poCC+N5w8(nhJ
//wadfmlmm_event_bajra