<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$teamMembers = [
    [
        'no' => '01',
        'nim' => '19241368',
        'name' => 'Zaizatun Solichah',
        'initials' => 'ZS',
        'badge' => 'Anggota 1',
    ],
    [
        'no' => '02',
        'nim' => '19241653',
        'name' => 'Kayla Nurrahma',
        'initials' => 'KN',
        'badge' => 'Anggota 2',
    ],
    [
        'no' => '03',
        'nim' => '19240731',
        'name' => 'Candra Rahmadan',
        'initials' => 'CR',
        'badge' => 'Anggota 3',
    ],
];

$serverOs = php_uname('s') . ' (' . php_uname('m') . ')';
$kernelRelease = php_uname('r');
$hostName = gethostname() ?: 'linux-server';
$webServer = $_SERVER['SERVER_SOFTWARE'] ?? 'Linux Web Server';
$phpVersion = PHP_VERSION;
$serverTime = date('d M Y, H:i:s') . ' WIB';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$serverProtocol = $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1';
?>
<!DOCTYPE html>
<html lang="id" data-theme="garden" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — Demonstrasi Web Server Linux | Kelompok 1</title>
    <!-- DAISY UI START -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <!-- DAISY UI END -->
</head>

<body class="min-h-screen flex flex-col bg-base-200 text-base-content antialiased">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-50 bg-base-100/90 backdrop-blur border-b border-base-300">
        <div class="navbar max-w-6xl mx-auto px-4">
            <div class="navbar-start gap-3">
                <a href="#beranda" class="flex items-center gap-2.5 font-bold text-lg tracking-tight">
                    <span class="w-9 h-9 rounded-lg bg-primary text-primary-content flex items-center justify-center shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                    </span>
                    <span>Kelompok 1</span>
                </a>
                <span class="badge badge-sm badge-outline hidden sm:inline-flex">Linux Web Server</span>
            </div>

            <nav class="navbar-center hidden md:flex">
                <ul class="menu menu-horizontal px-1 gap-1 font-medium">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#info-server">Info Server</a></li>
                    <li><a href="#kelompok">Anggota</a></li>
                </ul>
            </nav>

            <div class="navbar-end">
                <div class="badge badge-success gap-1.5 py-3 px-3 font-medium">
                    <span class="w-2 h-2 rounded-full bg-current animate-pulse"></span>
                    Server Aktif
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Hero / Welcome Section -->
        <section id="beranda" class="hero bg-base-100 border-b border-base-300 py-14 md:py-20">
            <div class="hero-content max-w-6xl mx-auto px-4 flex-col lg:flex-row gap-10 lg:gap-14">
                <div class="flex-1 text-center lg:text-left space-y-5">
                    <div class="inline-flex items-center gap-2 badge badge-primary badge-outline px-3 py-3 font-medium">
                        Demonstrasi Web Server Linux
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight">
                        Selamat Datang di Halaman
                        <span class="text-primary">Web Server Kelompok 1</span>
                    </h1>

                    <p class="text-base sm:text-lg text-base-content/75 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Halaman web statis-dinamis sederhana ini berjalan di atas sistem operasi Linux
                        sebagai bagian dari demonstrasi konfigurasi dan layanan web server.
                        Dibangun dengan PHP, Tailwind CSS, dan DaisyUI bertema <strong>Garden</strong>.
                    </p>

                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 pt-1">
                        <a href="#info-server" class="btn btn-primary">
                            Lihat Status Server
                        </a>
                        <a href="#kelompok" class="btn btn-outline">
                            Daftar Anggota
                        </a>
                    </div>
                </div>

                <!-- Terminal Mockup -->
                <div class="w-full max-w-md lg:max-w-lg">
                    <div class="mockup-code shadow-lg text-sm">
                        <pre data-prefix="$"><code>uname -sr</code></pre>
                        <pre data-prefix=">" class="text-success"><code><?= e(php_uname('s') . ' ' . $kernelRelease) ?></code></pre>
                        <pre data-prefix="$"><code>hostname</code></pre>
                        <pre data-prefix=">" class="text-info"><code><?= e($hostName) ?></code></pre>
                        <pre data-prefix="$"><code>curl -I http://localhost/</code></pre>
                        <pre data-prefix=">" class="text-warning"><code><?= e($serverProtocol) ?> 200 OK</code></pre>
                        <pre data-prefix=">" class="text-success"><code>Server: <?= e($webServer) ?></code></pre>
                    </div>
                </div>
            </div>
        </section>

        <!-- Server Info & Simple Components Section -->
        <section id="info-server" class="max-w-6xl mx-auto px-4 py-12 md:py-16 space-y-8">
            <div class="text-center max-w-xl mx-auto space-y-2">
                <h2 class="text-2xl sm:text-3xl font-bold">Informasi Web Server</h2>
                <p class="text-base-content/70">
                    Ringkasan lingkungan server Linux yang saat ini melayani halaman ini.
                </p>
            </div>

            <!-- DaisyUI Stats -->
            <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-100 w-full border border-base-300">
                <div class="stat">
                    <div class="stat-title">Sistem Operasi</div>
                    <div class="stat-value text-lg sm:text-xl text-primary"><?= e($serverOs) ?></div>
                    <div class="stat-desc">Kernel <?= e($kernelRelease) ?></div>
                </div>

                <div class="stat">
                    <div class="stat-title">Web Server</div>
                    <div class="stat-value text-lg sm:text-xl"><?= e($webServer) ?></div>
                    <div class="stat-desc">Host: <?= e($hostName) ?></div>
                </div>

                <div class="stat">
                    <div class="stat-title">Runtime PHP</div>
                    <div class="stat-value text-lg sm:text-xl text-secondary">v<?= e($phpVersion) ?></div>
                    <div class="stat-desc">Method: <?= e($requestMethod) ?></div>
                </div>

                <div class="stat">
                    <div class="stat-title">Waktu Server</div>
                    <div class="stat-value text-base sm:text-lg"><?= e($serverTime) ?></div>
                    <div class="stat-desc text-success font-medium">HTTP 200 OK</div>
                </div>
            </div>

            <!-- Simple Feature / Stack Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <h3 class="card-title text-base">Sistem Operasi Linux</h3>
                            <span class="badge badge-primary badge-sm">OS</span>
                        </div>
                        <p class="text-sm text-base-content/75">
                            Menyediakan fondasi server yang stabil, aman, dan ringan untuk menjalankan layanan HTTP.
                        </p>
                    </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <h3 class="card-title text-base">Layanan Web Server</h3>
                            <span class="badge badge-secondary badge-sm">HTTP</span>
                        </div>
                        <p class="text-sm text-base-content/75">
                            Memproses permintaan klien dan menyajikan file <code class="px-1 py-0.5 rounded bg-base-200 text-xs">index.php</code> ke browser.
                        </p>
                    </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <h3 class="card-title text-base">DaisyUI · Garden</h3>
                            <span class="badge badge-accent badge-sm">UI</span>
                        </div>
                        <p class="text-sm text-base-content/75">
                            Antarmuka responsif berbasis Tailwind CSS &amp; DaisyUI via CDN dengan tema natural <em>garden</em>.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Members Section -->
        <section id="kelompok" class="max-w-6xl mx-auto px-4 pb-16 space-y-8">
            <div class="divider"></div>

            <div class="text-center max-w-xl mx-auto space-y-2">
                <h2 class="text-2xl sm:text-3xl font-bold">Anggota Kelompok 1</h2>
                <p class="text-base-content/70">
                    Tim penyusun project demonstrasi web server Linux.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($teamMembers as $member): ?>
                    <article class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
                        <div class="card-body items-center text-center space-y-2">
                            <div class="w-16 h-16 rounded-full bg-primary text-primary-content flex items-center justify-center text-xl font-bold shadow-sm">
                                <?= e($member['initials']) ?>
                            </div>

                            <div class="space-y-1 pt-1">
                                <span class="badge badge-ghost badge-sm font-medium"><?= e($member['badge']) ?></span>
                                <h3 class="card-title text-lg justify-center"><?= e($member['name']) ?></h3>
                            </div>

                            <div class="badge badge-outline badge-primary font-mono px-3 py-2.5">
                                NIM: <?= e($member['nim']) ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

    </main>

    <!-- Simple Footer -->
    <footer class="footer footer-center bg-base-100 text-base-content border-t border-base-300 p-6">
        <aside class="space-y-1">
            <p class="font-semibold">
                Kelompok 1 — Demonstrasi Web Server Linux
            </p>
            <p class="text-sm text-base-content/70">
                Dibuat oleh Zaizatun Solichah, Kayla Nurrahma, &amp; Candra Rahmadan · Tema DaisyUI: <span class="font-medium">garden</span>
            </p>
        </aside>
    </footer>

</body>

</html>