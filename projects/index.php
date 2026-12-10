<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Projects';
$activeMenu = 'Projects';

$projects = get_all_projects();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">Archival Projects</h2>
                <p class="text-slate-400 text-sm mt-1">Manage all your universal website scraping and archiving projects.</p>
            </div>
            <a href="/projects/create.php" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl text-sm font-medium shadow">New Project</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($projects as $proj): ?>
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-lg text-white"><?= htmlspecialchars($proj['name']) ?></h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                                <?= htmlspecialchars($proj['status'] ?? 'pending') ?>
                            </span>
                        </div>
                        <p class="text-xs text-cyan-400 font-mono truncate mt-1"><?= htmlspecialchars($proj['url']) ?></p>
                        <div class="mt-4 space-y-1 text-xs text-slate-400">
                            <div>Max Depth: <span class="text-slate-200"><?= $proj['maxDepth'] ?? 2 ?></span></div>
                            <div>Max Pages: <span class="text-slate-200"><?= $proj['maxPages'] ?? 25 ?></span></div>
                            <div>Created: <span class="text-slate-200"><?= $proj['createdAt'] ?? 'N/A' ?></span></div>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-between pt-4 border-t border-slate-800">
                        <a href="/projects/view.php?id=<?= $proj['id'] ?>" class="px-3 py-1.5 bg-cyan-600/20 text-cyan-400 hover:bg-cyan-600/30 rounded-lg text-xs font-medium border border-cyan-500/30">View Project</a>
                        <form action="/projects/delete.php" method="POST" onsubmit="return confirm('Delete this project?');">
                            <input type="hidden" name="id" value="<?= $proj['id'] ?>">
                            <button type="submit" class="p-2 bg-rose-600/20 text-rose-400 hover:bg-rose-600/30 rounded-lg border border-rose-500/30 text-xs">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
