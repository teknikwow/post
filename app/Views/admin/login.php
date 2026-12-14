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
</head>
<body>
    <main class="login-page">
        <section class="login-panel">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">T<span>.</span></span>
                <span class="brand-name">TEKNIK<span> SOLUSI TEKNOLOGI</span></span>
            </a>
            <h1>Selamat datang.</h1>
            <p>Masuk ke dashboard untuk mengelola permintaan konsultasi.</p>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error login-alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success login-alert"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?>
                <div class="alert alert-error login-alert"><?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?></div>
            <?php endif; ?>
            <form class="login-form" action="<?= site_url('admin/login') ?>" method="post">
                <?= csrf_field() ?>
                <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="admin@teknik.id" autocomplete="username" required></label>
                <label>Kata sandi<input type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required></label>
                <button class="button button-lime" type="submit">Masuk ke dashboard <span>↗</span></button>
            </form>
            <a class="login-back" href="<?= site_url('/') ?>"><span>←</span> Kembali ke website</a>
        </section>
        <aside class="login-visual">
            <div class="login-visual-image"></div>
            <div class="login-visual-copy">
                <span>TEKNIK — ADMINISTRASI</span>
                <h2>Semua permintaan,<br>lebih mudah dipantau.</h2>
                <p>Kelola pesan dan tindak lanjut pelanggan dari satu tempat.</p>
            </div>
        </aside>
    </main>
</body>
</html>
