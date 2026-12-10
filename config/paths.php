<?php
/**
 * Application Configuration & Paths
 */

// Check required PHP extensions for shared hosting
$requiredExtensions = ['curl', 'dom', 'json', 'zip'];
foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        http_response_code(500);
        exit("Fatal Error: Required PHP extension '{$ext}' is not enabled on this server.");
    }
}

define('APP_NAME', 'OmniScrape - Universal Web Scraper & Website Archiver');
define('APP_VERSION', '2.5.0');
define('BASE_URL', 'http://localhost:3000');

define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PROJECTS_STORAGE', STORAGE_PATH . '/projects');
define('USERS_STORAGE', STORAGE_PATH . '/users');
define('LOGS_STORAGE', STORAGE_PATH . '/logs');

// Automatically create storage directories when missing
foreach ([STORAGE_PATH, PROJECTS_STORAGE, USERS_STORAGE, LOGS_STORAGE] as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
    }
}
