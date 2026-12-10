<?php
/**
 * OmniScrape cPanel Installation & Compatibility Checker
 */

$phpVersionCheck = version_compare(PHP_VERSION, '8.2.0', '>=');
$requiredExtensions = ['curl', 'dom', 'json', 'zip', 'openssl', 'fileinfo', 'mbstring'];
$extensionStatus = [];
$allExtensionsValid = true;

foreach ($requiredExtensions as $ext) {
    $loaded = extension_loaded($ext);
    $extensionStatus[$ext] = $loaded;
    if (!$loaded) $allExtensionsValid = false;
}

$storagePath = __DIR__ . '/storage';
$projectsPath = $storagePath . '/projects';
$logsPath = $storagePath . '/logs';

$storageWritable = false;
if (!file_exists($storagePath)) {
    @mkdir($storagePath, 0755, true);
}
if (!file_exists($projectsPath)) {
    @mkdir($projectsPath, 0755, true);
}
if (!file_exists($logsPath)) {
    @mkdir($logsPath, 0755, true);
}

$storageWritable = is_writable($storagePath) && is_writable($projectsPath) && is_writable($logsPath);

$readyToInstall = $phpVersionCheck && $allExtensionsValid && $storageWritable;

if (isset($_POST['complete_install']) && $readyToInstall) {
    file_put_contents($storagePath . '/installed.lock', date('Y-m-d H:i:s'));
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cPanel Installation - OmniScrape</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-white">cPanel Environment Check</h1>
            <p class="text-xs text-slate-400 mt-1">Verify PHP requirements and storage permissions before launching OmniScrape.</p>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between p-3 bg-slate-950 rounded-xl border border-slate-800">
                <span>PHP Version (>= 8.2)</span>
                <span class="<?= $phpVersionCheck ? 'text-emerald-400 font-bold' : 'text-rose-400' ?>"><?= PHP_VERSION ?> <?= $phpVersionCheck ? '✓' : '(Requires 8.2+)' ?></span>
            </div>

            <?php foreach ($extensionStatus as $ext => $loaded): ?>
                <div class="flex justify-between p-3 bg-slate-950 rounded-xl border border-slate-800">
                    <span class="capitalize">PHP Extension: <?= $ext ?></span>
                    <span class="<?= $loaded ? 'text-emerald-400 font-bold' : 'text-rose-400' ?>"><?= $loaded ? 'Installed ✓' : 'Missing ✗' ?></span>
                </div>
            <?php endforeach; ?>

            <div class="flex justify-between p-3 bg-slate-950 rounded-xl border border-slate-800">
                <span>Storage Writable (/storage)</span>
                <span class="<?= $storageWritable ? 'text-emerald-400 font-bold' : 'text-rose-400' ?>"><?= $storageWritable ? 'Writable ✓' : 'Not Writable ✗' ?></span>
            </div>
        </div>

        <?php if ($readyToInstall): ?>
            <form method="POST">
                <input type="hidden" name="complete_install" value="1">
                <button type="submit" class="w-full py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-medium rounded-xl shadow transition-all">
                    Complete Installation & Start App
                </button>
            </form>
        <?php else: ?>
            <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-xs">
                Please resolve the environment issues above on your cPanel hosting before starting the application.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
