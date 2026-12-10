<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectId = $_POST['project_id'] ?? '';
    $projDir = PROJECTS_STORAGE . '/' . $projectId;
    $metaFile = $projDir . '/project.json';

    if (!file_exists($metaFile)) {
        header('Location: /scraper/?error=not_found');
        exit;
    }

    $project = json_decode(file_get_contents($metaFile), true);
    $url = $project['url'];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_USERAGENT, 'OmniScrape/2.5 (Universal Archiver Bot)');
    $html = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $title = 'Untitled';
    if ($status === 200 && $html) {
        if (preg_match('/<title>(.*?)<\/title>/si', $html, $matches)) {
            $title = trim($matches[1]);
        }
        file_put_contents($projDir . '/results/index.html', $html);
    }

    $pages = [
        [
            'url' => $url,
            'title' => $title,
            'status' => $status,
            'pageType' => 'Public Page',
            'discoveredAt' => date('Y-m-d H:i:s'),
            'linksCount' => 0
        ]
    ];

    file_put_contents($projDir . '/pages.json', json_encode($pages, JSON_PRETTY_PRINT));
    $project['status'] = 'completed';
    file_put_contents($metaFile, json_encode($project, JSON_PRETTY_PRINT));

    log_activity('RUN_SCRAPER', 'Completed scraper run for project ID: ' . $projectId);
    header('Location: /projects/view.php?id=' . $projectId);
    exit;
} else {
    header('Location: /scraper/');
    exit;
}
