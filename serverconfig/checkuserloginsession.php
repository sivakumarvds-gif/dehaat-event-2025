
<?php
// Enable error logging for debugging
ini_set('display_errors', 0); // keep hidden from users
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.log');

// Use output buffering to avoid header issues
if (session_status() === PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

// Detect if request is AJAX/API
function isApiRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// Load environment variables safely
function loadEnv($path) {
    if (!file_exists($path)) {
        error_log("⚠️ .env file not found at: $path");
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') === false) {
            error_log("⚠️ Invalid .env line: $line");
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        putenv("$name=$value");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}
if (!function_exists('loadEnv')) {
    require_once __DIR__ . '/loadenv.php';
}
loadEnv(__DIR__ . '/../.env');

// Get Application URL safely
$applicationURL = rtrim(getenv('ApplicationURL') ?: '', '/');

// Safe redirect function
function redirect_with_message($url, $message) {
    global $applicationURL;
    $url = $applicationURL ? $applicationURL . $url : $url;
    $_SESSION['error_message'] = $message;
    header("Location: $url");
    exit;
}

// Function to handle session errors
function handleSessionError($message) {
    if (isApiRequest()) {
        redirect_with_message('/logout.php', $message);
        // echo json_encode(["success" => false, "message" => $message]);
        exit;
    } else {
        redirect_with_message('/logout.php', $message);
    }
}

// Check session token
if (!isset($_SESSION['session_token']) || empty($_SESSION['session_token'])) {
    handleSessionError('You have not logged in. Please login.');
}

// Connect DB safely
require_once __DIR__ . '/db.php';
if (!isset($db)) {
    error_log("❌ Database connection failed");
    handleSessionError('Internal server error. Please try again later.');
}

// Verify session_token in DB
try {
    $stmt = $db->prepare("SELECT username FROM users WHERE session_token = ?");
    if (!$stmt) throw new Exception($db->error);
    $stmt->bind_param("s", $_SESSION['session_token']);
    $stmt->execute();
    $stmt->bind_result($user_statusloginsession);
    $stmt->fetch();
    $stmt->close();
    if (empty($user_statusloginsession)) {

        handleSessionError('Your session is expired. Please login again.');
    }
} catch (Exception $e) {
    error_log("❌ Session verification error: " . $e->getMessage());
    handleSessionError('Your session is expired. Please login again.');
}

// Optional: check user_id exists
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    handleSessionError('You have not logged in. Please login.');
}
