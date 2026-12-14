<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
    <script src="<?= base_url('assets/js/admin.js') ?>" defer></script>
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="brand brand-light" href="<?= site_url('/') ?>">
                <span class="brand-mark"><small>wow</small></span></span>
                <span class="brand-name">TEKNIK<span> ADMIN PANEL</span></span>
            </a>
            <p class="admin-side-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Menu admin">
                <?php if (! $required): ?>
                    <a href="<?= site_url('/admin') ?>" class="admin-nav-link">▦ &nbsp; Ringkasan</a>
                    <a href="<?= site_url('admin/company') ?>" class="admin-nav-link">◈ &nbsp; Company profile</a>
                    <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                    <a href="<?= site_url('admin/products') ?>" class="admin-nav-link">▤ &nbsp; Katalog barang</a>
                    <a href="<?= site_url('admin/users') ?>" class="admin-nav-link">♙ &nbsp; Pengguna</a>
                <?php endif; ?>
                <a href="<?= site_url('admin/password') ?>" class="admin-nav-link active">⚙ &nbsp; Kata sandi</a>
            </nav>
            <div class="admin-side-bottom">
                <p>Masuk sebagai <?= esc($adminName) ?></p>
                <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">↪ &nbsp; Keluar dari dashboard</button></form>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" type="button" aria-label="Sembunyikan sidebar admin" aria-controls="admin-sidebar" aria-expanded="true" data-sidebar-toggle><span aria-hidden="true">☰</span></button>
                <span class="admin-breadcrumb">Dashboard &nbsp; / &nbsp; Ganti kata sandi</span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <section class="password-card">
                <div class="admin-heading"><div><p>KEAMANAN AKUN</p><h1><?= $required ? 'Perbarui kata sandi awal' : 'Ganti kata sandi' ?></h1></div></div>
                <?php if ($required): ?><div class="alert alert-error">Untuk keamanan, ganti kata sandi awal sebelum melanjutkan ke dashboard.</div><?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
                <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                <?php if ($errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                <form class="password-form" action="<?= site_url('admin/password') ?>" method="post">
                    <?= csrf_field() ?>
                    <label>Kata sandi saat ini<input type="password" name="current_password" autocomplete="current-password" required></label>
                    <label>Kata sandi baru<input type="password" name="password" minlength="8" maxlength="200" autocomplete="new-password" required><small>Gunakan minimal 8 karakter.</small></label>
                    <label>Ulangi kata sandi baru<input type="password" name="password_confirm" minlength="8" maxlength="200" autocomplete="new-password" required></label>
                    <div class="password-actions">
                        <?php if (! $required): ?><a href="<?= site_url('/admin') ?>">Batal</a><?php endif; ?>
                        <button class="button button-lime" type="submit">Simpan kata sandi <span>↗</span></button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
