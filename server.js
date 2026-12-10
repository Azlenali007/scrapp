import express from 'express';
import path from 'path';
import fs from 'fs';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = process.env.PORT || 3000;

// Enable error reporting for debugging
process.on('uncaughtException', (err) => {
    console.error('Uncaught Exception:', err);
});

app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ extended: true, limit: '50mb' }));

// Ensure storage directories
const STORAGE_DIR = path.join(__dirname, 'storage');
const PROJECTS_DIR = path.join(STORAGE_DIR, 'projects');
const LOGS_DIR = path.join(STORAGE_DIR, 'logs');
const SETTINGS_FILE = path.join(STORAGE_DIR, 'settings.json');

[STORAGE_DIR, PROJECTS_DIR, LOGS_DIR].forEach(dir => {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
    }
});

if (!fs.existsSync(SETTINGS_FILE)) {
    fs.writeFileSync(SETTINGS_FILE, JSON.stringify({
        max_crawl_depth: 3,
        max_pages: 50,
        request_delay: 1000,
        request_timeout: 15,
        user_agent: 'OmniScrape/2.5'
    }, null, 2));
}

function logActivity(action, details) {
    const logFile = path.join(LOGS_DIR, 'activity.log');
    const entry = JSON.stringify({
        timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
        ip: '127.0.0.1',
        action,
        details
    }) + '\n';
    try {
        fs.appendFileSync(logFile, entry);
    } catch (e) {}
}

// API Routes
app.get('/api/stats', (req, res) => {
    try {
        const projects = fs.existsSync(PROJECTS_DIR) ? fs.readdirSync(PROJECTS_DIR).filter(f => {
            return fs.statSync(path.join(PROJECTS_DIR, f)).isDirectory();
        }) : [];
        let totalPages = 0;
        let successfulPages = 0;
        let failedPages = 0;
        let totalStorageBytes = 0;

        projects.forEach(id => {
            const projDir = path.join(PROJECTS_DIR, id);
            const pagesFile = path.join(projDir, 'pages.json');
            if (fs.existsSync(pagesFile)) {
                const pages = JSON.parse(fs.readFileSync(pagesFile, 'utf8'));
                totalPages += pages.length;
                pages.forEach(p => {
                    if (p.status === 200) successfulPages++;
                    else failedPages++;
                });
            }
            const assetsDir = path.join(projDir, 'assets');
            if (fs.existsSync(assetsDir)) {
                const walk = (d) => {
                    fs.readdirSync(d).forEach(file => {
                        const fp = path.join(d, file);
                        if (fs.statSync(fp).isDirectory()) walk(fp);
                        else totalStorageBytes += fs.statSync(fp).size;
                    });
                };
                walk(assetsDir);
            }
        });

        res.json({
            totalProjects: projects.length,
            totalPages,
            successfulPages,
            failedPages,
            storageMB: (totalStorageBytes / (1024 * 1024)).toFixed(2)
        });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.get('/api/projects', (req, res) => {
    try {
        const projects = fs.existsSync(PROJECTS_DIR) ? fs.readdirSync(PROJECTS_DIR)
            .filter(f => fs.statSync(path.join(PROJECTS_DIR, f)).isDirectory())
            .map(id => {
                const metaPath = path.join(PROJECTS_DIR, id, 'project.json');
                return fs.existsSync(metaPath) ? JSON.parse(fs.readFileSync(metaPath, 'utf8')) : { id };
            }) : [];
        res.json(projects);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.post('/api/projects', (req, res) => {
    try {
        const { name, url, max_depth = 2, max_pages = 25 } = req.body;
        if (!url) return res.status(400).json({ success: false, error: 'URL required' });

        const id = 'proj_' + Date.now();
        const projDir = path.join(PROJECTS_DIR, id);
        fs.mkdirSync(projDir, { recursive: true });
        fs.mkdirSync(path.join(projDir, 'assets'), { recursive: true });
        fs.mkdirSync(path.join(projDir, 'results'), { recursive: true });

        const projectName = name || new URL(url).hostname;
        const projectData = {
            id,
            name: projectName,
            url,
            maxDepth: parseInt(max_depth),
            maxPages: parseInt(max_pages),
            status: 'pending',
            createdAt: new Date().toISOString().replace('T', ' ').substring(0, 19)
        };

        fs.writeFileSync(path.join(projDir, 'project.json'), JSON.stringify(projectData, null, 2));
        fs.writeFileSync(path.join(projDir, 'pages.json'), JSON.stringify([], null, 2));
        fs.writeFileSync(path.join(projDir, 'links.json'), JSON.stringify([], null, 2));
        fs.writeFileSync(path.join(projDir, 'tables.json'), JSON.stringify([], null, 2));
        fs.writeFileSync(path.join(projDir, 'metadata.json'), JSON.stringify({}, null, 2));

        logActivity('CREATE_PROJECT', `Created project ${projectName} (${url})`);
        res.json({ success: true, id });
    } catch (err) {
        res.status(500).json({ success: false, error: err.message });
    }
});

// Serve frontend views with stable layout and mobile slider drawer
function renderLayout(title, currentPath, content) {
    const navItems = [
        { href: '/', label: 'Dashboard' },
        { href: '/browser/', label: 'Live Web Viewer' },
        { href: '/projects/create.php', label: 'New Project' },
        { href: '/explorer/', label: 'Page Explorer' },
        { href: '/scraper/', label: 'Scraping Tools' },
        { href: '/file-manager/', label: 'File Manager' },
        { href: '/exports/', label: 'Export Center' },
        { href: '/history/', label: 'Scraping History' },
        { href: '/settings/', label: 'Settings' }
    ];

    return `<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${title} - OmniScrape Archiver</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: { 500: '#06b6d4', 600: '#0891b2' } }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans h-screen flex overflow-hidden antialiased" x-data="{ sidebarOpen: false }">
    <!-- Backdrop for mobile slider -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-sm md:hidden"></div>

    <!-- Sidebar Slider / Drawer -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-slate-900 border-r border-slate-800 flex flex-col shrink-0 h-full select-none transition-transform duration-300 ease-in-out md:translate-x-0">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg tracking-tight bg-gradient-to-r from-cyan-400 to-indigo-400 bg-clip-text text-transparent">OmniScrape</h1>
                    <p class="text-xs text-slate-400">Web Archiving Tool</p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto text-sm">
            ${navItems.map(item => {
                const active = currentPath === item.href || (currentPath === '/index.php' && item.href === '/');
                return `<a href="${item.href}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all ${active ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white'}">${item.label}</a>`;
            }).join('')}
        </nav>

        <div class="p-4 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between shrink-0">
            <span>Single-User Mode</span>
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
        </div>
    </aside>

    <!-- Main Content Area & Navbar -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <header class="h-16 border-b border-slate-800 bg-slate-900/50 backdrop-blur-md px-6 flex items-center justify-between shrink-0 z-25">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg bg-slate-800 text-slate-300 hover:text-white focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <span class="text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">${title}</span>
            </div>
            <a href="/projects/create.php" class="px-4 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-medium shadow">New Project</a>
        </header>
        <main class="flex-1 overflow-y-auto p-8 space-y-6">
            ${content}
        </main>
    </div>
</body>
</html>`;
}

function handleDashboard(req, res) {
    let projects = [];
    try {
        if (fs.existsSync(PROJECTS_DIR)) {
            projects = fs.readdirSync(PROJECTS_DIR)
                .filter(f => fs.statSync(path.join(PROJECTS_DIR, f)).isDirectory())
                .map(id => {
                    const metaPath = path.join(PROJECTS_DIR, id, 'project.json');
                    return fs.existsSync(metaPath) ? JSON.parse(fs.readFileSync(metaPath, 'utf8')) : { id, name: id, url: '' };
                });
        }
    } catch (e) {}

    const content = `
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Dashboard</h2>
            <p class="text-slate-400 text-sm mt-1">Overview of universal web scraping projects and archive statistics.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl">
                <p class="text-xs font-medium text-slate-400">Total Projects</p>
                <h3 class="text-3xl font-bold text-white mt-1">${projects.length}</h3>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl">
                <p class="text-xs font-medium text-slate-400">Status</p>
                <h3 class="text-3xl font-bold text-emerald-400 mt-1">Operational</h3>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl shadow-xl">
                <p class="text-xs font-medium text-slate-400">Storage Mode</p>
                <h3 class="text-3xl font-bold text-cyan-400 mt-1">JSON Files</h3>
            </div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Archival Projects</h3>
            ${projects.length === 0 ? '<p class="text-slate-400 text-sm">No projects created yet. <a href="/projects/create.php" class="text-cyan-400 underline">Create one</a>.</p>' :
            projects.map(p => `<div class="p-3 bg-slate-950 rounded-xl mb-2 flex justify-between items-center"><span class="font-medium text-white">${p.name}</span><span class="text-cyan-400 text-xs">${p.url}</span></div>`).join('')}
        </div>
    `;
    res.send(renderLayout('Dashboard', req.path, content));
}

app.get('/', handleDashboard);
app.get('/index.php', handleDashboard);

app.get('/projects/create.php', (req, res) => {
    const content = `
        <div class="max-w-2xl space-y-6">
            <h2 class="text-2xl font-bold tracking-tight text-white">Create Archival Project</h2>
            <form onsubmit="event.preventDefault(); createProj();" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
                <div>
                    <label class="text-xs font-semibold text-slate-300">Project Name</label>
                    <input type="text" id="pName" placeholder="My Archive" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-300">Target URL *</label>
                    <input type="url" id="pUrl" required placeholder="https://example.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 mt-1">
                </div>
                <button type="submit" class="w-full py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-medium rounded-xl shadow">Create Project</button>
            </form>
            <script>
                async function createProj() {
                    const res = await fetch('/api/projects', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name: document.getElementById('pName').value, url: document.getElementById('pUrl').value })
                    });
                    const data = await res.json();
                    if (data.success) {
                        Swal.fire('Success', 'Project created successfully!', 'success').then(() => window.location.href = '/');
                    } else {
                        Swal.fire('Error', data.error || 'Failed', 'error');
                    }
                }
            </script>
        </div>
    `;
    res.send(renderLayout('New Project', '/projects/create.php', content));
});

app.get('/browser/', (req, res) => {
    const content = `
        <div class="space-y-4 flex-1 flex flex-col h-full">
            <h2 class="text-2xl font-bold tracking-tight text-white">Live Web Viewer</h2>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-3 flex gap-3">
                <input type="url" id="browseUrl" value="https://example.com" class="flex-1 bg-slate-950 border border-slate-800 rounded-lg px-4 py-2 text-sm text-slate-200">
                <button onclick="loadBrowser()" class="px-5 py-2 bg-cyan-600 text-white rounded-lg text-sm">Fetch</button>
            </div>
            <div class="flex-1 bg-slate-900 border border-slate-800 rounded-xl overflow-hidden min-h-[500px]">
                <iframe id="browserFrame" class="w-full h-full bg-white border-0"></iframe>
            </div>
            <script>
                function loadBrowser() {
                    const u = document.getElementById('browseUrl').value;
                    document.getElementById('browserFrame').src = 'https://api.allorigins.win/raw?url=' + encodeURIComponent(u);
                }
                loadBrowser();
            </script>
        </div>
    `;
    res.send(renderLayout('Live Web Viewer', '/browser/', content));
});

// Fallback for other routes
app.use((req, res) => {
    const content = `
        <div class="text-center py-20 space-y-4">
            <h2 class="text-2xl font-bold text-white">Module Ready</h2>
            <p class="text-slate-400 text-sm">This module is part of the OmniScrape archiving tool suite.</p>
            <a href="/" class="inline-block px-4 py-2 bg-cyan-600 text-white rounded-xl text-sm">Return to Dashboard</a>
        </div>
    `;
    res.send(renderLayout('OmniScrape', req.path, content));
});

app.listen(Number(PORT), '0.0.0.0', () => {
    console.log(`OmniScrape server running on port ${PORT}`);
});
