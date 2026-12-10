<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$id = $_GET['id'] ?? '';
$projDir = PROJECTS_STORAGE . '/' . $id;
$metaFile = $projDir . '/project.json';

if (!file_exists($metaFile)) {
    header('Location: /projects/');
    exit;
}

$project = json_decode(file_get_contents($metaFile), true);
$pagesFile = $projDir . '/pages.json';
$pages = file_exists($pagesFile) ? json_decode(file_get_contents($pagesFile), true) : [];

$pageTitle = $project['name'] ?? 'Project View';
$activeMenu = 'Projects';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white"><?= htmlspecialchars($project['name']) ?></h2>
                <p class="text-cyan-400 font-mono text-xs mt-1"><?= htmlspecialchars($project['url']) ?></p>
            </div>
            <div class="flex gap-3">
                <a href="/scraper/?id=<?= $id ?>" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl text-sm font-medium shadow">Run Scraper</a>
                <a href="/exports/?id=<?= $id ?>" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-sm font-medium shadow">Export ZIP</a>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-lg">Discovered Pages (<?= count($pages) ?>)</h3>
            <?php if (empty($pages)): ?>
                <p class="text-slate-400 text-sm">No pages discovered yet. Run the scraper to crawl this website.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-800 text-slate-400 uppercase text-xs">
                            <tr>
                                <th class="pb-3 font-semibold">Title</th>
                                <th class="pb-3 font-semibold">URL</th>
                                <th class="pb-3 font-semibold">Status</th>
                                <th class="pb-3 font-semibold">Links</th>
                                <th class="pb-3 font-semibold">Discovered At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <?php foreach ($pages as $page): ?>
                                <tr class="hover:bg-slate-800/40">
                                    <td class="py-3 font-medium text-white"><?= htmlspecialchars($page['title'] ?? 'Untitled') ?></td>
                                    <td class="py-3 text-cyan-400 truncate max-w-xs font-mono text-xs"><?= htmlspecialchars($page['url']) ?></td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 rounded text-xs font-bold <?= ($page['status'] ?? 0) == 200 ? 'text-emerald-400 bg-emerald-500/10' : 'text-rose-400 bg-rose-500/10' ?>">
                                            <?= $page['status'] ?? 500 ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-slate-300"><?= $page['linksCount'] ?? 0 ?></td>
                                    <td class="py-3 text-slate-400 text-xs"><?= $page['discoveredAt'] ?? '' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
