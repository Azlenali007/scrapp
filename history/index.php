<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Version History';
$activeMenu = 'Version History';
$logFile = LOGS_STORAGE . '/activity.log';
$logs = [];
if (file_exists($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach (array_reverse($lines) as $line) {
        $decoded = json_decode($line, true);
        if ($decoded) $logs[] = $decoded;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Version & Activity History</h2>
            <p class="text-slate-400 text-sm mt-1">Audit trail of scraping jobs, changes, and user actions.</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-lg">Activity Audit Log</h3>
            <div class="space-y-2 font-mono text-xs max-h-[500px] overflow-auto bg-slate-950 p-4 rounded-xl border border-slate-800">
                <?php if (empty($logs)): ?>
                    <p class="text-slate-500 font-sans">No activity logs recorded yet.</p>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <div class="flex items-start gap-3 pb-2 border-b border-slate-900">
                            <span class="text-slate-500"><?= $log['timestamp'] ?? '' ?></span>
                            <span class="text-cyan-400 font-bold">[<?= htmlspecialchars($log['action'] ?? '') ?>]</span>
                            <span class="text-slate-300"><?= htmlspecialchars($log['details'] ?? '') ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
