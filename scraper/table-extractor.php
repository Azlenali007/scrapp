<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Table Extractor';
$activeMenu = 'Scraping Engine';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8 space-y-4">
        <h2 class="text-2xl font-bold text-white">Table Extractor</h2>
        <p class="text-slate-400 text-sm">Extract tabular HTML data into structured records.</p>
        <a href="/scraper/" class="text-cyan-400 underline text-sm">&larr; Back to Scraper Engine</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
