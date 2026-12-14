<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= esc($company['hero_description']) ?>">
    <title><?= esc($title ?? 'Teknik | Solusi Teknologi') ?></title>
    <?= $this->renderSection('head') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?= site_url('/') ?>" aria-label="<?= esc($company['company_name']) ?>, halaman utama">
                <span class="brand-mark">T<span>.</span></span>
                <span class="brand-name"><?= esc(strtoupper($company['company_name'])) ?><span><?= esc(strtoupper($company['brand_subtitle'])) ?></span></span>
            </a>
            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false">☰</button>
            <nav class="site-nav" aria-label="Navigasi utama">
                <a href="<?= site_url('/#layanan') ?>">Layanan</a>
                <a href="<?= site_url('/#tentang') ?>">Tentang kami</a>
                <a href="<?= site_url('/#kontak') ?>">Kontak</a>
                <a class="nav-cta" href="<?= site_url('/#kontak') ?>">Konsultasi <span>↗</span></a>
            </nav>
        </div>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <a class="brand brand-light" href="<?= site_url('/') ?>">
                <span class="brand-mark">T<span>.</span></span>
                <span class="brand-name"><?= esc(strtoupper($company['company_name'])) ?><span><?= esc(strtoupper($company['brand_subtitle'])) ?></span></span>
            </a>
            <p><?= esc($company['hero_description']) ?></p>
            <a class="footer-top" href="#top">Kembali ke atas ↑</a>
        </div>
        <div class="container footer-bottom">
            <span>© <?= date('Y') ?> <?= esc($company['company_name']) ?>. Hak cipta dilindungi.</span>
            <a href="<?= site_url('/admin/login') ?>">Admin</a>
        </div>
    </footer>
    <script>
        const menuButton = document.querySelector('.menu-toggle');
        const siteNav = document.querySelector('.site-nav');
        if (menuButton && siteNav) {
            menuButton.addEventListener('click', () => {
                const isOpen = siteNav.classList.toggle('is-open');
                menuButton.setAttribute('aria-expanded', String(isOpen));
            });
        }
    </script>
</body>
</html>
