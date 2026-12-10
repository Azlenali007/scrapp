<?php
/**
 * Core Helper Functions for OmniScrape (Single-User Tool)
 */

require_once __DIR__ . '/../config/paths.php';

function log_activity($action, $details) {
    $logFile = LOGS_STORAGE . '/activity.log';
    $entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'CLI',
        'action' => $action,
        'details' => $details
    ];
    @file_put_contents($logFile, json_encode($entry) . PHP_EOL, FILE_APPEND);
}

function json_response($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function get_all_projects() {
    $projects = [];
    if (is_dir(PROJECTS_STORAGE)) {
        $dirs = array_filter(scandir(PROJECTS_STORAGE), function($item) {
            return $item !== '.' && $item !== '..' && is_dir(PROJECTS_STORAGE . '/' . $item);
        });
        foreach ($dirs as $id) {
            $metaFile = PROJECTS_STORAGE . '/' . $id . '/project.json';
            if (file_exists($metaFile)) {
                $projects[] = json_decode(file_get_contents($metaFile), true);
            }
        }
    }
    return $projects;
}
