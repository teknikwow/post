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
                <a href="<?= site_url('admin/company') ?>" class="admin-nav-link">◈ &nbsp; Company profile</a>
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link active">▣ &nbsp; Layanan & portofolio</a>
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
                <span class="admin-breadcrumb">Dashboard &nbsp; / &nbsp; Layanan & portofolio</span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>KONTEN WEBSITE</p><h1>Layanan & portofolio</h1></div>
                <span class="admin-date"><?= esc((string) count($categories)) ?> kategori · <?= esc((string) count($projects)) ?> pekerjaan</span>
            </div>
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error"><strong>Periksa kembali:</strong><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

            <section class="catalog-section">
                <div class="catalog-section-heading">
                    <div><p>KATEGORI LAYANAN</p><h2><?= $editingCategory === null ? 'Tambah kategori' : 'Edit kategori' ?></h2></div>
                    <span>Jumlah kategori di halaman utama menyesuaikan daftar ini.</span>
                </div>
                <div class="catalog-columns">
                    <form class="catalog-form" action="<?= site_url('admin/catalog/category/save') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= esc((string) ($editingCategory['id'] ?? 0)) ?>">
                        <label>Nama kategori<input name="name" value="<?= esc(old('name', $editingCategory['name'] ?? '')) ?>" required maxlength="100" placeholder="Contoh: Instalasi PABX"></label>
                        <label>Slug URL<input name="slug" value="<?= esc(old('slug', $editingCategory['slug'] ?? '')) ?>" required maxlength="120" pattern="[A-Za-z0-9_]+(?:-[A-Za-z0-9_]+)*" placeholder="contoh-instalasi"><small>Gunakan huruf/angka dan tanda hubung, misalnya instalasi-pabx.</small></label>
                        <label>Deskripsi singkat<textarea name="short_description" rows="2" required maxlength="500"><?= esc(old('short_description', $editingCategory['short_description'] ?? '')) ?></textarea></label>
                        <label>Deskripsi kategori<textarea name="description" rows="3" required maxlength="4000"><?= esc(old('description', $editingCategory['description'] ?? '')) ?></textarea></label>
                        <label>Foto kategori <small>JPG, PNG, atau WebP, maksimal 5 MB. Kosongkan jika tidak ingin mengganti foto.</small>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                        </label>
                        <?php if (! empty($editingCategory['image_path'])): ?><img class="catalog-current-image" src="<?= base_url($editingCategory['image_path']) ?>" alt="Foto kategori saat ini: <?= esc($editingCategory['name']) ?>"><?php endif; ?>
                        <div class="catalog-form-row">
                            <label>Ikon
                                <select name="icon" required>
                                    <?php $selectedIcon = old('icon', $editingCategory['icon'] ?? 'network'); ?>
                                    <option value="eye" <?= $selectedIcon === 'eye' ? 'selected' : '' ?>>CCTV / Keamanan</option>
                                    <option value="sun" <?= $selectedIcon === 'sun' ? 'selected' : '' ?>>Energi / Solar</option>
                                    <option value="screen" <?= $selectedIcon === 'screen' ? 'selected' : '' ?>>Display</option>
                                    <option value="queue" <?= $selectedIcon === 'queue' ? 'selected' : '' ?>>Mesin antrian</option>
                                    <option value="network" <?= $selectedIcon === 'network' ? 'selected' : '' ?>>Jaringan / umum</option>
                                </select>
                            </label>
                            <label>Urutan<input type="number" name="sort_order" value="<?= esc(old('sort_order', $editingCategory['sort_order'] ?? count($categories) * 10)) ?>" min="0" max="9999"></label>
                        </div>
                        <div class="catalog-form-actions">
                            <?php if ($editingCategory !== null): ?><a href="<?= site_url('admin/catalog') ?>">Batal</a><?php endif; ?>
                            <button class="button button-lime" type="submit"><?= $editingCategory === null ? 'Tambah kategori' : 'Simpan kategori' ?> <span>↗</span></button>
                        </div>
                    </form>
                    <div class="table-card">
                        <div class="table-heading"><h2>Daftar kategori</h2><span><?= esc((string) count($categories)) ?> kategori</span></div>
                        <div class="table-scroll">
                            <table class="inquiry-table">
                                <thead><tr><th>Foto / nama</th><th>Slug</th><th>Aksi</th></tr></thead>
                                <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td>
                                            <div class="catalog-project-cell">
                                                <?php if (! empty($category['image_path'])): ?><img src="<?= base_url($category['image_path']) ?>" alt=""><?php else: ?><span class="catalog-category-placeholder" aria-hidden="true"><?= esc(strtoupper(substr($category['name'], 0, 1))) ?></span><?php endif; ?>
                                                <div><strong><?= esc($category['name']) ?></strong><small><?= esc($category['short_description']) ?></small></div>
                                            </div>
                                        </td>
                                        <td><?= esc($category['slug']) ?></td>
                                        <td class="user-actions">
                                            <a href="<?= site_url('admin/catalog?edit_category=' . $category['id']) ?>">Edit</a>
                                            <form action="<?= site_url('admin/catalog/category/' . $category['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori ini? Kategori yang sudah dipakai tidak dapat dihapus.')">
                                                <?= csrf_field() ?><button type="submit">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <section class="catalog-section">
                <div class="catalog-section-heading">
                    <div><p>HASIL PEKERJAAN</p><h2><?= $editingProject === null ? 'Tambah portofolio' : 'Edit detail pekerjaan' ?></h2></div>
                    <span>Foto dan detail ditampilkan pada halaman kategori layanan.</span>
                </div>
                <div class="catalog-columns project-editor">
                    <form class="catalog-form" action="<?= site_url('admin/catalog/project/save') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= esc((string) ($editingProject['id'] ?? 0)) ?>">
                        <label>Kategori layanan
                            <?php $selectedCategory = (string) old('category_id', $editingProject['category_id'] ?? ''); ?>
                            <select name="category_id" required>
                                <option value="">Pilih kategori</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= esc((string) $category['id']) ?>" <?= $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>Nama pekerjaan<input name="title" value="<?= esc(old('title', $editingProject['title'] ?? '')) ?>" required maxlength="150" placeholder="Contoh: Pemasangan CCTV area gudang"></label>
                        <label>Deskripsi detail<textarea name="description" rows="5" required maxlength="4000" placeholder="Jelaskan kebutuhan, lingkup pekerjaan, dan hasil pemasangan."><?= esc(old('description', $editingProject['description'] ?? '')) ?></textarea></label>
                        <div class="catalog-form-row">
                            <label>Lokasi<input name="location" value="<?= esc(old('location', $editingProject['location'] ?? '')) ?>" maxlength="160" placeholder="Kota / area"></label>
                            <label>Tanggal selesai<input type="date" name="completed_at" value="<?= esc(old('completed_at', $editingProject['completed_at'] ?? '')) ?>"></label>
                        </div>
                        <label>Foto pekerjaan <small>JPG, PNG, atau WebP, maksimal 5 MB.</small>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $editingProject === null ? 'required' : '' ?>>
                        </label>
                        <?php if ($editingProject !== null): ?><img class="catalog-current-image" src="<?= base_url($editingProject['image_path']) ?>" alt="Foto saat ini: <?= esc($editingProject['title']) ?>"><?php endif; ?>
                        <div class="catalog-form-actions">
                            <?php if ($editingProject !== null): ?><a href="<?= site_url('admin/catalog') ?>">Batal</a><?php endif; ?>
                            <button class="button button-lime" type="submit"><?= $editingProject === null ? 'Tambah pekerjaan' : 'Simpan pekerjaan' ?> <span>↗</span></button>
                        </div>
                    </form>
                    <section class="table-card">
                        <div class="table-heading"><h2>Portofolio tersimpan</h2><span><?= esc((string) count($projects)) ?> pekerjaan</span></div>
                        <div class="table-scroll">
                            <table class="inquiry-table">
                                <thead><tr><th>Foto / pekerjaan</th><th>Kategori</th><th>Aksi</th></tr></thead>
                                <tbody>
                                <?php if ($projects === []): ?>
                                    <tr><td class="empty-state" colspan="3">Belum ada detail pekerjaan.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($projects as $project): ?>
                                        <tr>
                                            <td><div class="catalog-project-cell"><img src="<?= base_url($project['image_path']) ?>" alt=""><div><strong><?= esc($project['title']) ?></strong><small><?= esc($project['location'] ?? 'Lokasi belum diisi') ?></small></div></div></td>
                                            <td><?= esc($project['category_name']) ?></td>
                                            <td class="user-actions">
                                                <a href="<?= site_url('admin/catalog?edit_project=' . $project['id']) ?>">Edit</a>
                                                <form action="<?= site_url('admin/catalog/project/' . $project['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus detail pekerjaan ini?')">
                                                    <?= csrf_field() ?><button type="submit">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
