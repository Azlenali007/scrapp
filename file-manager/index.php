<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'File Manager';
$activeMenu = 'File Manager';
$projects = get_all_projects();
$selectedId = $_GET['id'] ?? ($projects[0]['id'] ?? '');

$files = [];
if ($selectedId) {
    $projDir = PROJECTS_STORAGE . '/' . $selectedId;
    if (is_dir($projDir)) {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($projDir, RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            $files[] = [
                'path' => str_replace($projDir . '/', '', $file->getPathname()),
                'size' => $file->getSize(),
                'mtime' => date('Y-m-d H:i:s', $file->getMTime())
            ];
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">File Manager</h2>
                <p class="text-slate-400 text-sm mt-1">Browse generated HTML files, assets, and JSON records.</p>
            </div>
            <form method="GET">
                <select name="id" onchange="this.form.submit()" class="bg-slate-900 border border-slate-800 text-sm rounded-xl px-4 py-2 text-slate-200">
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $selectedId === $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-lg">Project Files (<?= count($files) ?>)</h3>
            <div class="overflow-x-auto font-mono text-xs">
                <table class="w-full text-left">
                    <thead class="border-b border-slate-800 text-slate-400 uppercase">
                        <tr>
                            <th class="pb-3">File Path</th>
                            <th class="pb-3">Size</th>
                            <th class="pb-3">Modified</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        <?php foreach ($files as $f): ?>
                            <tr class="hover:bg-slate-800/45">
                                <td class="py-3 text-cyan-300"><?= htmlspecialchars($f['path']) ?></td>
                                <td class="py-3 text-slate-400"><?= number_format($f['size'] / 1024, 1) ?> KB</td>
                                <td class="py-3 text-slate-400"><?= $f['mtime'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
