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
                <a href="<?= site_url('/admin') ?>" class="admin-nav-link active">▦ &nbsp; Ringkasan</a>
                <a href="<?= site_url('admin/company') ?>" class="admin-nav-link">◈ &nbsp; Company profile</a>
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                <a href="<?= site_url('admin/products') ?>" class="admin-nav-link">▤ &nbsp; Katalog barang</a>
                <a href="<?= site_url('admin/users') ?>" class="admin-nav-link">♙ &nbsp; Pengguna</a>
                <a href="<?= site_url('admin/password') ?>" class="admin-nav-link">⚙ &nbsp; Kata sandi</a>
            </nav>
            <div class="admin-side-bottom">
                <p>Masuk sebagai <?= esc($adminName) ?></p>
                <form action="<?= site_url('admin/logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit">↪ &nbsp; Keluar dari dashboard</button>
                </form>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" type="button" aria-label="Sembunyikan sidebar admin" aria-controls="admin-sidebar" aria-expanded="true" data-sidebar-toggle><span aria-hidden="true">☰</span></button>
                <span class="admin-breadcrumb">Dashboard &nbsp; / &nbsp; Ringkasan</span>
                <div class="admin-user-actions">
                    <a href="<?= site_url('admin/password') ?>">Ganti kata sandi</a>
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>OVERVIEW</p><h1>Dashboard</h1></div>
                <span class="admin-date"><?= esc(date('l, d F Y')) ?></span>
            </div>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <section class="stats-grid" aria-label="Ringkasan permintaan">
                <article class="stat-card"><div class="stat-label">Total permintaan <span class="stat-dot"></span></div><strong class="stat-value"><?= esc((string) $total) ?></strong></article>
                <article class="stat-card"><div class="stat-label">Permintaan baru <span class="stat-dot"></span></div><strong class="stat-value"><?= esc((string) $newCount) ?></strong></article>
                <article class="stat-card"><div class="stat-label">Sedang diproses <span class="stat-dot"></span></div><strong class="stat-value"><?= esc((string) $progress) ?></strong></article>
                <article class="stat-card"><div class="stat-label">Selesai <span class="stat-dot"></span></div><strong class="stat-value"><?= esc((string) $completed) ?></strong></article>
            </section>
            <section class="table-card">
                <div class="table-heading"><h2>Permintaan konsultasi</h2><span><?= esc((string) count($inquiries)) ?> terbaru ditampilkan</span></div>
                <div class="table-scroll">
                    <table class="inquiry-table">
                        <thead><tr><th>Pelanggan</th><th>Layanan</th><th>Invoice</th><th>Pesan</th><th>Diterima</th><th>Status</th><th>Perbarui</th><th>Aksi</th></tr></thead>
                        <tbody>
                        <?php if ($inquiries === []): ?>
                            <tr><td class="empty-state" colspan="8">Belum ada permintaan. Pesan dari formulir website akan muncul di sini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($inquiries as $inquiry): ?>
                                <tr>
                                    <td><strong><?= esc($inquiry['name']) ?></strong><small><?= esc($inquiry['email']) ?><br><?= esc($inquiry['phone']) ?></small></td>
                                    <td><?= esc($services[$inquiry['service']]['name'] ?? $inquiry['service']) ?></td>
                                    <td class="admin-invoice-cell">
                                        <?php $invoice = $invoicesByInquiry[(int) $inquiry['id']] ?? null; ?>
                                        <?php if ($invoice !== null): ?>
                                            <a class="invoice-admin-link" href="<?= site_url('admin/permintaan/' . $inquiry['id']) ?>"><?= esc($invoice['invoice_number']) ?> ↗</a>
                                            <small><?= $invoice['quote_published_at'] === null ? 'Menunggu penawaran' : 'Penawaran diterbitkan' ?></small>
                                        <?php else: ?>
                                            Belum dibuat
                                        <?php endif; ?>
                                    </td>
                                    <td class="inquiry-message"><?= esc($inquiry['message']) ?></td>
                                    <td><?= esc(date('d M Y', strtotime($inquiry['created_at']))) ?><small><?= esc(date('H:i', strtotime($inquiry['created_at']))) ?></small></td>
                                    <td><span class="status-pill status-<?= esc($inquiry['status']) ?>"><?= esc(ucfirst($inquiry['status'])) ?></span></td>
                                    <td>
                                        <form class="status-form" action="<?= site_url('admin/permintaan/' . $inquiry['id'] . '/status') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <select name="status" aria-label="Status permintaan">
                                                <option value="baru" <?= $inquiry['status'] === 'baru' ? 'selected' : '' ?>>Baru</option>
                                                <option value="diproses" <?= $inquiry['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                                <option value="selesai" <?= $inquiry['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                            </select>
                                            <button type="submit">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="inquiry-actions">
                                        <a class="invoice-admin-link" href="<?= site_url('admin/permintaan/' . $inquiry['id']) ?>">Chat / penawaran ↗</a>
                                        <form action="<?= site_url('admin/permintaan/' . $inquiry['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus permintaan konsultasi ini secara permanen? Invoice, penawaran, tanda tangan, dan percakapan terkait juga akan dihapus.')">
                                            <?= csrf_field() ?>
                                            <button class="inquiry-delete-button" type="submit">Hapus konsultasi</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
