<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Scraping Engine';
$activeMenu = 'Scraping Engine';
$projects = get_all_projects();
$selectedId = $_GET['id'] ?? ($projects[0]['id'] ?? '');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-6 max-w-4xl">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Scraping Control Panel</h2>
            <p class="text-slate-400 text-sm mt-1">Execute PHP cURL crawling, DOM parsing, and asset extraction.</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-5">
            <form action="/api/scrape-page.php" method="POST" class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-slate-300">Select Project</label>
                    <select name="project_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1 focus:outline-none focus:border-cyan-500">
                        <?php foreach ($projects as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $selectedId === $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['url']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <a href="/scraper/website-scraper.php?id=<?= $selectedId ?>" class="p-4 bg-slate-950 border border-slate-800 rounded-xl hover:border-cyan-500 transition-all text-center block">
                        <div class="font-bold text-white text-sm">Full Website Scraper</div>
                        <div class="text-xs text-slate-400 mt-1">Crawl entire domain up to max depth</div>
                    </a>
                    <a href="/scraper/link-extractor.php?id=<?= $selectedId ?>" class="p-4 bg-slate-950 border border-slate-800 rounded-xl hover:border-cyan-500 transition-all text-center block">
                        <div class="font-bold text-white text-sm">Link & Asset Extractor</div>
                        <div class="text-xs text-slate-400 mt-1">Extract all anchor links, CSS, and JS</div>
                    </a>
                </div>

                <button type="submit" class="w-full py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-medium rounded-xl shadow-lg shadow-cyan-600/30 transition-all">
                    Start Active Scraper Job
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
