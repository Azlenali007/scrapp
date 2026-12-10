<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $maxDepth = intval($_POST['max_depth'] ?? 2);
    $maxPages = intval($_POST['max_pages'] ?? 25);

    if (empty($url)) {
        $error = 'Target URL is required.';
    } else {
        $id = 'proj_' . time();
        $projDir = PROJECTS_STORAGE . '/' . $id;
        mkdir($projDir, 0755, true);
        mkdir($projDir . '/assets', 0755, true);
        mkdir($projDir . '/results', 0755, true);

        if (empty($name)) {
            $parsed = parse_url($url);
            $name = $parsed['host'] ?? 'Website Archive';
        }

        $projectData = [
            'id' => $id,
            'name' => $name,
            'url' => $url,
            'maxDepth' => $maxDepth,
            'maxPages' => $maxPages,
            'status' => 'pending',
            'createdAt' => date('Y-m-d H:i:s')
        ];

        file_put_contents($projDir . '/project.json', json_encode($projectData, JSON_PRETTY_PRINT));
        file_put_contents($projDir . '/pages.json', json_encode([], JSON_PRETTY_PRINT));
        file_put_contents($projDir . '/links.json', json_encode([], JSON_PRETTY_PRINT));
        file_put_contents($projDir . '/tables.json', json_encode([], JSON_PRETTY_PRINT));
        file_put_contents($projDir . '/metadata.json', json_encode([], JSON_PRETTY_PRINT));

        log_activity('CREATE_PROJECT', 'Created project: ' . $name . ' (' . $url . ')');
        header('Location: /projects/view.php?id=' . $id);
        exit;
    }
}

$pageTitle = 'Create Project';
$activeMenu = 'Projects';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 max-w-2xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Create Archival Project</h2>
            <p class="text-slate-400 text-sm mt-1">Configure target URL and crawling parameters.</p>
        </div>

        <?php if ($error): ?>
            <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-sm"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div>
                <label class="text-xs font-semibold text-slate-300">Project Name (Optional)</label>
                <input type="text" name="name" placeholder="My Website Archive" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1 focus:outline-none focus:border-cyan-500">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-300">Target Website URL *</label>
                <input type="url" name="url" required placeholder="https://example.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1 focus:outline-none focus:border-cyan-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold text-slate-300">Max Crawl Depth</label>
                    <input type="number" name="max_depth" value="2" min="1" max="5" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1 focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-300">Max Pages</label>
                    <input type="number" name="max_pages" value="25" min="5" max="100" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1 focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="/projects/" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-sm font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl text-sm font-medium shadow">Create Project</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
