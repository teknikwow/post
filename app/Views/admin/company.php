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
                <a href="<?= site_url('/admin') ?>" class="admin-nav-link">▦ &nbsp; Ringkasan</a>
                <a href="<?= site_url('admin/company') ?>" class="admin-nav-link active">◈ &nbsp; Company profile</a>
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                <a href="<?= site_url('admin/products') ?>" class="admin-nav-link">▤ &nbsp; Katalog barang</a>
                <a href="<?= site_url('admin/users') ?>" class="admin-nav-link">♙ &nbsp; Pengguna</a>
                <a href="<?= site_url('admin/password') ?>" class="admin-nav-link">⚙ &nbsp; Kata sandi</a>
            </nav>
            <div class="admin-side-bottom">
                <p>Masuk sebagai <?= esc($adminName) ?></p>
                <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">↪ &nbsp; Keluar dari dashboard</button></form>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" type="button" aria-label="Sembunyikan sidebar admin" aria-controls="admin-sidebar" aria-expanded="true" data-sidebar-toggle><span aria-hidden="true">☰</span></button>
                <span class="admin-breadcrumb">Dashboard &nbsp; / &nbsp; Company profile</span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>KONTEN WEBSITE</p><h1>Edit company profile</h1></div>
            </div>
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <form class="admin-form-card" action="<?= site_url('admin/company') ?>" method="post">
                <?= csrf_field() ?>
                <section class="admin-form-section">
                    <h2>Identitas & kontak</h2>
                    <div class="admin-form-grid">
                        <label>Nama perusahaan<input name="company_name" value="<?= esc(old('company_name', $company['company_name'])) ?>" required maxlength="100"></label>
                        <label>Subjudul brand<input name="brand_subtitle" value="<?= esc(old('brand_subtitle', $company['brand_subtitle'])) ?>" required maxlength="100"></label>
                        <label>Nomor telepon tampilan<input name="phone" value="<?= esc(old('phone', $company['phone'])) ?>" required maxlength="40"></label>
                        <label>WhatsApp (format internasional, hanya angka)<input name="whatsapp" value="<?= esc(old('whatsapp', $company['whatsapp'])) ?>" required minlength="8" maxlength="30"></label>
                        <label class="form-wide">Email perusahaan<input type="email" name="email" value="<?= esc(old('email', $company['email'])) ?>" required maxlength="150"></label>
                    </div>
                </section>
                <section class="admin-form-section">
                    <h2>Bagian hero</h2>
                    <div class="admin-form-grid">
                        <label class="form-wide">Teks kecil / eyebrow<input name="hero_eyebrow" value="<?= esc(old('hero_eyebrow', $company['hero_eyebrow'])) ?>" required maxlength="100"></label>
                        <label>Judul utama<input name="hero_title" value="<?= esc(old('hero_title', $company['hero_title'])) ?>" required maxlength="120"></label>
                        <label>Judul aksen<input name="hero_accent" value="<?= esc(old('hero_accent', $company['hero_accent'])) ?>" required maxlength="120"></label>
                        <label class="form-wide">Deskripsi<textarea name="hero_description" rows="3" required maxlength="2000"><?= esc(old('hero_description', $company['hero_description'])) ?></textarea></label>
                    </div>
                </section>
                <section class="admin-form-section">
                    <h2>Bagian tentang kami</h2>
                    <div class="admin-form-grid">
                        <label class="form-wide">Teks kecil / eyebrow<input name="about_eyebrow" value="<?= esc(old('about_eyebrow', $company['about_eyebrow'])) ?>" required maxlength="100"></label>
                        <label>Judul utama<input name="about_title" value="<?= esc(old('about_title', $company['about_title'])) ?>" required maxlength="120"></label>
                        <label>Judul aksen<input name="about_accent" value="<?= esc(old('about_accent', $company['about_accent'])) ?>" required maxlength="120"></label>
                        <label class="form-wide">Deskripsi<textarea name="about_description" rows="3" required maxlength="2000"><?= esc(old('about_description', $company['about_description'])) ?></textarea></label>
                    </div>
                </section>
                <section class="admin-form-section">
                    <h2>Bagian kontak</h2>
                    <div class="admin-form-grid">
                        <label class="form-wide">Teks kecil / eyebrow<input name="contact_eyebrow" value="<?= esc(old('contact_eyebrow', $company['contact_eyebrow'])) ?>" required maxlength="100"></label>
                        <label>Judul utama<input name="contact_title" value="<?= esc(old('contact_title', $company['contact_title'])) ?>" required maxlength="120"></label>
                        <label>Judul aksen<input name="contact_accent" value="<?= esc(old('contact_accent', $company['contact_accent'])) ?>" required maxlength="120"></label>
                        <label class="form-wide">Deskripsi<textarea name="contact_description" rows="3" required maxlength="2000"><?= esc(old('contact_description', $company['contact_description'])) ?></textarea></label>
                    </div>
                </section>
                <div class="admin-form-actions"><button class="button button-lime" type="submit">Simpan perubahan <span>↗</span></button></div>
            </form>
        </main>
    </div>
</body>
</html>
