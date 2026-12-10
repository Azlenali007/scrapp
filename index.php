<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Dashboard';
$activeMenu = 'Dashboard';

$projects = get_all_projects();
$totalProjects = count($projects);
$totalPages = 0;
$successfulPages = 0;
$failedPages = 0;
$totalStorageBytes = 0;

foreach ($projects as $proj) {
    $projDir = PROJECTS_STORAGE . '/' . $proj['id'];
    $pagesFile = $projDir . '/pages.json';
    if (file_exists($pagesFile)) {
        $pages = json_decode(file_get_contents($pagesFile), true);
        if (is_array($pages)) {
            $totalPages += count($pages);
            foreach ($pages as $p) {
                if (isset($p['status']) && $p['status'] == 200) $successfulPages++;
                else $failedPages++;
            }
        }
    }
    if (is_dir($projDir . '/assets')) {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($projDir . '/assets', RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            $totalStorageBytes += $file->getSize();
        }
    }
}
$storageMB = number_format($totalStorageBytes / (1024 * 1024), 2);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="p-8 space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Dashboard</h2>
            <p class="text-slate-400 text-sm mt-1">Overview of universal web scraping projects and archive statistics.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Total Projects</p>
                    <h3 class="text-3xl font-bold text-white mt-1"><?= $totalProjects ?></h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center border border-cyan-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Discovered Pages</p>
                    <h3 class="text-3xl font-bold text-white mt-1"><?= $totalPages ?></h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center border border-indigo-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Successful / Failed</p>
                    <h3 class="text-3xl font-bold text-emerald-400 mt-1">
                        <?= $successfulPages ?> <span class="text-rose-400 text-xl font-normal">/ <?= $failedPages ?></span>
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Storage Used</p>
                    <h3 class="text-3xl font-bold text-cyan-400 mt-1"><?= $storageMB ?> <span class="text-sm font-normal text-slate-400">MB</span></h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                </div>
            </div>
        </div>

        <!-- Recent Projects Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Archival Projects</h3>
            <?php if (empty($projects)): ?>
                <p class="text-slate-400 text-sm">No projects created yet. <a href="/projects/create.php" class="text-cyan-400 underline">Create your first project</a>.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-800 text-slate-400 uppercase text-xs">
                            <tr>
                                <th class="pb-3 font-semibold">Project Name</th>
                                <th class="pb-3 font-semibold">Target URL</th>
                                <th class="pb-3 font-semibold">Status</th>
                                <th class="pb-3 font-semibold">Created At</th>
                                <th class="pb-3 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <?php foreach ($projects as $proj): ?>
                                <tr class="hover:bg-slate-800/40">
                                    <td class="py-3 font-medium text-white"><?= htmlspecialchars($proj['name']) ?></td>
                                    <td class="py-3 text-cyan-400 truncate max-w-xs font-mono text-xs"><?= htmlspecialchars($proj['url']) ?></td>
                                    <td class="py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                                            <?= htmlspecialchars($proj['status'] ?? 'pending') ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-slate-400 text-xs"><?= htmlspecialchars($proj['createdAt'] ?? 'N/A') ?></td>
                                    <td class="py-3 text-right">
                                        <a href="/projects/view.php?id=<?= $proj['id'] ?>" class="px-3 py-1 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium rounded-lg">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
