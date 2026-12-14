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
    <script src="<?= base_url('assets/js/product-catalog.js') ?>" defer></script>
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="brand brand-light" href="<?= site_url('/') ?>">
                <span class="brand-mark"><small>WOW</small></span></span>
                <span class="brand-name">TEKNIK<span> ADMIN PANEL</span></span>
            </a>
            <p class="admin-side-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Menu admin">
                <a href="<?= site_url('/admin') ?>" class="admin-nav-link">▦ &nbsp; Ringkasan</a>
                <a href="<?= site_url('admin/company') ?>" class="admin-nav-link">◈ &nbsp; Company profile</a>
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                <a href="<?= site_url('admin/products') ?>" class="admin-nav-link active">▤ &nbsp; Katalog barang</a>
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
                <span class="admin-breadcrumb"><a href="<?= site_url('/admin') ?>">Dashboard</a> &nbsp; / &nbsp; Katalog barang</span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>BARANG & PERANGKAT</p><h1>Katalog barang</h1></div>
                <span class="admin-date"><?= esc((string) count($products)) ?> barang</span>
            </div>
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error"><strong>Periksa kembali:</strong><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

            <section class="catalog-section">
                <div class="catalog-section-heading">
                    <div><p>KATALOG PENAWARAN</p><h2><?= $editing === null ? 'Tambah barang' : 'Edit barang' ?></h2></div>
                    <span>Harga jual dihitung otomatis dari harga beli +15%; harga di penawaran tetap dapat disesuaikan.</span>
                </div>
                <div class="catalog-columns">
                    <form class="catalog-form" action="<?= site_url('admin/products/save') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= esc((string) ($editing['id'] ?? 0)) ?>">
                        <label>Nama barang<input name="name" value="<?= esc(old('name', $editing['name'] ?? '')) ?>" required maxlength="200" placeholder="Contoh: Kamera CCTV 4MP"></label>
                        <?php $purchasePriceRequired = $editing === null || ($editing['purchase_price'] ?? null) !== null; ?>
                        <label>Harga beli (Rp)<small>Harga jual katalog otomatis ditambah markup 15% dari harga beli.</small><input id="product-purchase-price" type="number" name="purchase_price" value="<?= esc(old('purchase_price', (string) ($editing['purchase_price'] ?? ''))) ?>" <?= $purchasePriceRequired ? 'required' : '' ?> min="0" max="869565217391" step="1"></label>
                        <label>Harga jual katalog (Rp)<small>Harga ini yang terisi otomatis pada penawaran.</small>
                            <output id="product-marked-up-price" data-current-price="<?= esc((string) ($editing['unit_price'] ?? '')) ?>" data-placeholder="Masukkan harga beli" aria-live="polite"><?= $editing !== null ? 'Rp ' . esc(number_format((float) $editing['unit_price'], 0, ',', '.')) : 'Masukkan harga beli' ?></output>
                        </label>
                        <label>Foto barang <small>JPG, PNG, atau WebP, maksimal 5 MB. Foto hanya ditampilkan di dashboard admin.</small>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $editing === null ? 'required' : '' ?>>
                        </label>
                        <?php if ($editing !== null): ?><img class="catalog-current-image" src="<?= base_url($editing['image_path']) ?>" alt="Foto barang saat ini: <?= esc($editing['name']) ?>"><?php endif; ?>
                        <div class="catalog-form-actions">
                            <?php if ($editing !== null): ?><a href="<?= site_url('admin/products') ?>">Batal</a><?php endif; ?>
                            <button class="button button-lime" type="submit"><?= $editing === null ? 'Tambah barang' : 'Simpan barang' ?> <span>↗</span></button>
                        </div>
                    </form>
                    <section class="table-card">
                        <div class="table-heading"><h2>Barang tersimpan</h2><span><?= esc((string) count($products)) ?> barang</span></div>
                        <div class="table-scroll">
                            <table class="inquiry-table">
                                <thead><tr><th>Foto / barang</th><th>Harga satuan</th><th>Aksi</th></tr></thead>
                                <tbody>
                                <?php if ($products === []): ?>
                                    <tr><td class="empty-state" colspan="3">Belum ada barang di katalog.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><div class="catalog-project-cell"><img src="<?= base_url($product['image_path']) ?>" alt=""><div><strong><?= esc($product['name']) ?></strong></div></div></td>
                                                <td><small>Harga beli: <?= ($product['purchase_price'] ?? null) === null ? 'belum diisi' : 'Rp ' . esc(number_format((float) $product['purchase_price'], 0, ',', '.')) ?></small><br>Harga jual: Rp <?= esc(number_format((float) $product['unit_price'], 0, ',', '.')) ?></td>
                                            <td class="user-actions">
                                                <a href="<?= site_url('admin/products?edit=' . $product['id']) ?>">Edit</a>
                                                <form action="<?= site_url('admin/products/' . $product['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus barang ini dan foto katalognya? Penawaran yang sudah diterbitkan tetap tersimpan.')">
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
