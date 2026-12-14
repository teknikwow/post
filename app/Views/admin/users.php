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
                <a href="<?= site_url('admin/catalog') ?>" class="admin-nav-link">▣ &nbsp; Layanan & portofolio</a>
                <a href="<?= site_url('admin/products') ?>" class="admin-nav-link">▤ &nbsp; Katalog barang</a>
                <a href="<?= site_url('admin/users') ?>" class="admin-nav-link active">♙ &nbsp; Pengguna</a>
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
                <span class="admin-breadcrumb">Dashboard &nbsp; / &nbsp; Pengguna</span>
                <div class="admin-user-actions">
                    <form action="<?= site_url('admin/logout') ?>" method="post"><?= csrf_field() ?><button type="submit">Keluar</button></form>
                    <div class="admin-user"><span class="admin-avatar"><?= esc(strtoupper(substr((string) $adminName, 0, 1))) ?></span><?= esc($adminName) ?></div>
                </div>
            </header>
            <div class="admin-heading">
                <div><p>AKSES DASHBOARD</p><h1>Kelola pengguna</h1></div>
                <span class="admin-date"><?= esc((string) count($users)) ?> akun admin</span>
            </div>
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <div class="users-layout">
                <section class="user-form-card">
                    <h2><?= $editing === null ? 'Tambah pengguna' : 'Edit pengguna' ?></h2>
                    <p class="form-help">Pengguna baru dapat masuk ke dashboard admin. Kata sandi minimal 8 karakter.</p>
                    <form class="admin-user-form" action="<?= site_url('admin/users/save') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= esc((string) ($editing['id'] ?? 0)) ?>">
                        <label>Nama<input name="name" value="<?= esc(old('name', $editing['name'] ?? '')) ?>" required maxlength="100"></label>
                        <label>Email<input type="email" name="email" value="<?= esc(old('email', $editing['email'] ?? '')) ?>" required maxlength="150"></label>
                        <label>Nomor telepon WhatsApp<input type="tel" name="phone" value="<?= esc(old('phone', $editing['phone'] ?? '')) ?>" <?= $editing === null ? 'required' : '' ?> minlength="8" maxlength="25" placeholder="+62 812 3456 7890" autocomplete="tel"><small>Gunakan kode negara, misalnya +62. Diperlukan saat menambahkan pengguna baru.</small></label>
                        <?php if ($editing === null || (int) $editing['id'] !== $currentId): ?>
                            <label><?= $editing === null ? 'Kata sandi awal' : 'Kata sandi baru (opsional)' ?>
                                <input type="password" name="password" <?= $editing === null ? 'required' : '' ?> minlength="8" maxlength="200" autocomplete="new-password">
                                <?php if ($editing !== null): ?><small>Kosongkan jika tidak ingin mengganti kata sandi.</small><?php endif; ?>
                            </label>
                        <?php else: ?>
                            <p class="form-help">Untuk mengganti kata sandi akun ini, gunakan menu Kata sandi.</p>
                        <?php endif; ?>
                        <div class="user-form-actions">
                            <?php if ($editing !== null): ?><a href="<?= site_url('admin/users') ?>">Batal</a><?php endif; ?>
                            <button class="button button-lime" type="submit"><?= $editing === null ? 'Tambah pengguna' : 'Simpan perubahan' ?> <span>↗</span></button>
                        </div>
                    </form>
                </section>
                <section class="table-card">
                    <div class="table-heading"><h2>Daftar pengguna</h2><span><?= esc((string) count($users)) ?> akun</span></div>
                    <div class="table-scroll">
                        <table class="inquiry-table">
                            <thead><tr><th>Nama</th><th>Email</th><th>Telepon / WhatsApp</th><th>Akses</th><th>Aksi</th></tr></thead>
                            <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><strong><?= esc($user['name']) ?></strong><?php if ((int) $user['id'] === $currentId): ?><small>Akun Anda</small><?php endif; ?></td>
                                    <td><?= esc($user['email']) ?></td>
                                    <td>
                                        <?php $whatsappPhone = preg_replace('/\D+/', '', (string) ($user['phone'] ?? '')) ?? ''; ?>
                                        <?php if ($whatsappPhone !== ''): ?>
                                            <a href="https://wa.me/<?= esc($whatsappPhone) ?>" target="_blank" rel="noopener noreferrer"><?= esc($user['phone']) ?></a>
                                        <?php else: ?>
                                            <small>Belum diisi</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="status-pill <?= \App\Models\AdminUserModel::requiresPasswordChange($user['must_change_password']) ? 'status-diproses' : 'status-selesai' ?>"><?= \App\Models\AdminUserModel::requiresPasswordChange($user['must_change_password']) ? 'Ganti sandi' : 'Aktif' ?></span></td>
                                    <td class="user-actions">
                                        <a href="<?= site_url('admin/users?edit=' . $user['id']) ?>">Edit</a>
                                        <?php if ((int) $user['id'] !== $currentId && count($users) > 1): ?>
                                            <form action="<?= site_url('admin/users/' . $user['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus pengguna ini?')">
                                                <?= csrf_field() ?><button type="submit">Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
