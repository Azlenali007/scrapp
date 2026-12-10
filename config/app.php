<?php
/**
 * Application Settings & Defaults
 */

require_once __DIR__ . '/paths.php';

$settingsFile = STORAGE_PATH . '/settings.json';
if (!file_exists($settingsFile)) {
    $defaultSettings = [
        'max_crawl_depth' => 3,
        'max_pages' => 50,
        'request_delay' => 1000,
        'request_timeout' => 15,
        'user_agent' => 'OmniScrape/2.5 (Universal Archiver Bot)',
        'allowed_domains' => [],
        'theme' => 'dark'
    ];
    file_put_contents($settingsFile, json_encode($defaultSettings, JSON_PRETTY_PRINT));
}

function get_app_settings() {
    global $settingsFile;
    if (file_exists($settingsFile)) {
        return json_decode(file_get_contents($settingsFile), true);
    }
    return [];
}
