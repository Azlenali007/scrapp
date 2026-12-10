<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$pageTitle = 'Browser Simulator';
$activeMenu = 'Browser Simulator';

$targetUrl = $_GET['url'] ?? 'https://example.com';
$htmlContent = '';
$fetchStatus = '';

if (isset($_GET['url'])) {
    $ch = curl_init($targetUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'OmniScrape/2.5 (Universal Archiver Bot)');
    $htmlContent = curl_exec($ch);
    $fetchStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col min-w-0 overflow-y-auto" x-data="{ mode: 'preview', url: '<?= htmlspecialchars($targetUrl) ?>' }">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <div class="p-8 space-y-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">Browser Simulator</h2>
                <p class="text-slate-400 text-sm">Fetch and inspect target website HTML and DOM structure using PHP cURL.</p>
            </div>
            <div class="flex gap-2">
                <button @click="mode = 'preview'" :class="mode === 'preview' ? 'bg-cyan-600 text-white' : 'bg-slate-800 text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-medium">HTML Preview</button>
                <button @click="mode = 'source'" :class="mode === 'source' ? 'bg-cyan-600 text-white' : 'bg-slate-800 text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-medium">Raw Source</button>
            </div>
        </div>

        <form method="GET" action="" class="bg-slate-900 border border-slate-800 rounded-xl p-3 flex items-center gap-3 shadow-xl">
            <div class="flex-1 flex items-center bg-slate-950 border border-slate-800 rounded-lg px-3 py-1.5">
                <svg class="w-4 h-4 text-slate-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                <input type="url" name="url" x-model="url" required class="w-full bg-transparent text-sm text-slate-200 focus:outline-none" placeholder="https://example.com">
            </div>
            <button type="submit" class="px-5 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-medium rounded-lg shadow">Fetch</button>
        </form>

        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-2xl flex-1 flex flex-col min-h-[500px]">
            <?php if ($htmlContent !== ''): ?>
                <div class="bg-slate-800/60 px-4 py-2 border-b border-slate-800 flex items-center justify-between text-xs text-slate-400">
                    <div>URL: <span class="text-cyan-400 font-mono"><?= htmlspecialchars($targetUrl) ?></span></div>
                    <div>HTTP Status: <span class="text-emerald-400 font-bold"><?= $fetchStatus ?></span></div>
                </div>
                <div class="flex-1 bg-white text-slate-950 overflow-hidden flex flex-col">
                    <div class="flex-1" x-show="mode === 'preview'">
                        <iframe srcdoc="<?= htmlspecialchars($htmlContent, ENT_QUOTES) ?>" class="w-full h-full border-0"></iframe>
                    </div>
                    <div class="flex-1 bg-slate-950 p-4 text-cyan-300 font-mono text-xs overflow-auto" x-show="mode === 'source'" style="display: none;">
                        <pre><?= htmlspecialchars($htmlContent) ?></pre>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex-1 flex flex-col items-center justify-center text-slate-500 space-y-2">
                    <svg class="w-12 h-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <p class="text-sm">Enter a URL above and click Fetch to simulate browsing via PHP cURL.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
