<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/app.php';
require_login();

$pageTitle = 'Settings';
$activeMenu = 'Settings';
$settingsFile = STORAGE_PATH . '/settings.json';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newSettings = [
        'max_crawl_depth' => intval($_POST['max_crawl_depth'] ?? 3),
        'max_pages' => intval($_POST['max_pages'] ?? 50),
        'request_delay' => intval($_POST['request_delay'] ?? 1000),
        'request_timeout' => intval($_POST['request_timeout'] ?? 15),
        'user_agent' => trim($_POST['user_agent'] ?? 'OmniScrape/2.5'),
    ];
    file_put_contents($settingsFile, json_encode($newSettings, JSON_PRETTY_PRINT));
    log_activity('UPDATE_SETTINGS', 'Updated global scraper settings.');
    $success = true;
}

$settings = get_app_settings();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6 max-w-2xl">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Scraper Settings</h2>
            <p class="text-slate-400 text-sm mt-1">Global configuration parameters for crawling and requests.</p>
        </div>

        <?php if ($success): ?>
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm">Settings saved successfully!</div>
        <?php endif; ?>

        <form method="POST" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div>
                <label class="text-xs font-semibold text-slate-300">Max Crawl Depth</label>
                <input type="number" name="max_crawl_depth" value="<?= $settings['max_crawl_depth'] ?? 3 ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-300">Max Pages Per Project</label>
                <input type="number" name="max_pages" value="<?= $settings['max_pages'] ?? 50 ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-300">Request Delay (ms)</label>
                <input type="number" name="request_delay" value="<?= $settings['request_delay'] ?? 1000 ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-300">User Agent String</label>
                <input type="text" name="user_agent" value="<?= htmlspecialchars($settings['user_agent'] ?? '') ?>" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 font-mono mt-1">
            </div>

            <button type="submit" class="w-full py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-medium rounded-xl shadow-lg shadow-cyan-600/30 transition-all">
                Save Settings
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
