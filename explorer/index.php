<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Page Explorer';
$activeMenu = 'Page Explorer';
$projects = get_all_projects();
$selectedId = $_GET['id'] ?? ($projects[0]['id'] ?? '');

$pages = [];
if ($selectedId) {
    $pagesFile = PROJECTS_STORAGE . '/' . $selectedId . '/pages.json';
    if (file_exists($pagesFile)) {
        $pages = json_decode(file_get_contents($pagesFile), true);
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
                <h2 class="text-2xl font-bold tracking-tight text-white">Page Explorer</h2>
                <p class="text-slate-400 text-sm mt-1">Organized discovered pages by public, login-protected, and dashboard categories.</p>
            </div>
            <form method="GET" class="flex gap-2">
                <select name="id" onchange="this.form.submit()" class="bg-slate-900 border border-slate-800 text-sm rounded-xl px-4 py-2 text-slate-200">
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $selectedId === $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-lg">Discovered Pages (<?= count($pages) ?>)</h3>
            <?php if (empty($pages)): ?>
                <p class="text-slate-400 text-sm">No pages discovered for this project yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-800 text-slate-400 uppercase text-xs">
                            <tr>
                                <th class="pb-3 font-semibold">Title</th>
                                <th class="pb-3 font-semibold">URL</th>
                                <th class="pb-3 font-semibold">Category</th>
                                <th class="pb-3 font-semibold">Status</th>
                                <th class="pb-3 font-semibold">Links</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <?php foreach ($pages as $page): ?>
                                <tr class="hover:bg-slate-800/40">
                                    <td class="py-3 font-medium text-white"><?= htmlspecialchars($page['title'] ?? 'Untitled') ?></td>
                                    <td class="py-3 text-cyan-400 font-mono text-xs truncate max-w-xs"><?= htmlspecialchars($page['url']) ?></td>
                                    <td class="py-3"><span class="px-2 py-0.5 rounded text-xs bg-slate-800 text-slate-300"><?= $page['pageType'] ?? 'Public Page' ?></span></td>
                                    <td class="py-3"><span class="px-2 py-0.5 rounded text-xs font-bold <?= ($page['status'] ?? 0) == 200 ? 'text-emerald-400 bg-emerald-500/10' : 'text-rose-400 bg-rose-500/10' ?>"><?= $page['status'] ?? 200 ?></span></td>
                                    <td class="py-3 text-slate-300"><?= $page['linksCount'] ?? 0 ?></td>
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
