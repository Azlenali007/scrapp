<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Export Center';
$activeMenu = 'Export Center';
$projects = get_all_projects();
$selectedId = $_GET['id'] ?? ($projects[0]['id'] ?? '');

if (isset($_GET['download']) && $_GET['download'] === 'zip' && $selectedId) {
    $projDir = PROJECTS_STORAGE . '/' . $selectedId;
    if (is_dir($projDir)) {
        $zipName = $selectedId . '_archive.zip';
        $zipPath = sys_get_temp_dir() . '/' . $zipName;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($projDir, RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($projDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
            $zip->close();

            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zipName . '"');
            header('Content-Length: ' . filesize($zipPath));
            readfile($zipPath);
            unlink($zipPath);
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6 max-w-2xl">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Export Center</h2>
            <p class="text-slate-400 text-sm mt-1">Download complete website archives as ZIP files using PHP ZipArchive.</p>
        </div>

        <form method="GET" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <input type="hidden" name="download" value="zip">
            <div>
                <label class="text-xs font-semibold text-slate-300">Select Project to Export</label>
                <select name="id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $selectedId === $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['url']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-medium rounded-xl shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Complete Website ZIP
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
