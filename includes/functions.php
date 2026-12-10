<?php
/**
 * Core Helper Functions for OmniScrape (cPanel Shared Hosting compatible)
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
    $fp = fopen($logFile, 'a');
    if ($fp) {
        if (flock($fp, LOCK_EX)) {
            fwrite($fp, json_encode($entry) . PHP_EOL);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }
}

function json_response($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function safe_write_json($filePath, $data) {
    $fp = fopen($filePath, 'w');
    if ($fp) {
        if (flock($fp, LOCK_EX)) {
            fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
            flock($fp, LOCK_UN);
        }
        fclose($fp);
        return true;
    }
    return false;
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
