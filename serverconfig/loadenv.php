<?php
ini_set('display_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.log');
if (!function_exists('loadEnv')) {
    function loadEnv($path)
    {
        if (!file_exists($path)) {
            error_log("⚠️ .env file not found at: " . $path);
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;

            if (strpos($line, '=') === false) {
                error_log("⚠️ Invalid .env line (no = found): " . $line);
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name  = trim($name);
            $value = trim($value);

            putenv("$name=$value");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}
loadEnv(__DIR__ . '/../.env');

// Optional: debug
error_log("ApplicationURL=" . var_export(getenv('ApplicationURL'), true));
