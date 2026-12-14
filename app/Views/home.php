<?= $this->extend('layouts/site') ?>

<?= $this->section('head') ?>
<link rel="canonical" href="https://teknikwow.github.io/post/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= esc($company['company_name']) ?>">
<meta property="og:title" content="<?= esc($title) ?>">
<meta property="og:description" content="<?= esc($company['hero_description']) ?>">
<meta property="og:url" content="https://teknikwow.github.io/post/">
<?php
$organizationSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Organization',
    'name'        => $company['company_name'],
    'url'         => 'https://teknikwow.github.io/post/',
    'email'       => $company['email'],
    'telephone'   => $company['phone'],
    'description' => $company['hero_description'],
];
?>
<script type="application/ld+json"><?= json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero" id="top">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> <?= esc(strtoupper($company['hero_eyebrow'])) ?></p>
            <h1><?= esc($company['hero_title']) ?><br><span><?= esc($company['hero_accent']) ?></span></h1>
            <p class="hero-lead"><?= esc($company['hero_description']) ?></p>
            <div class="hero-actions">
                <a class="button button-lime" href="#kontak">Ceritakan kebutuhan Anda <span>↗</span></a>
                <a class="text-link" href="#layanan">Jelajahi layanan <span>↓</span></a>
            </div>
            <div class="hero-note">
                <span class="note-icon">✳</span>
                <span>Konsultasi kebutuhan<br><strong>sebelum pemasangan</strong></span>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-image" role="img" aria-label="Teknisi sedang melakukan instalasi sistem teknologi"></div>
            <div class="image-stamp"><span>01 — <?= esc(str_pad((string) count($services), 2, '0', STR_PAD_LEFT)) ?></span><strong>Rancang.<br>Pasang. Uji.</strong></div>
            <div class="image-caption"><span class="caption-dot"></span> SOLUSI YANG TERHUBUNG</div>
            <div class="hero-outline"></div>
        </div>
    </div>
    <div class="hero-bottom container">
        <span>LAYANAN TERINTEGRASI</span>
        <div class="hero-services">
            <?php $heroServiceIndex = 0; ?>
            <?php foreach ($services as $service): ?>
                <?php if ($heroServiceIndex > 0): ?><i></i><?php endif; ?>
                <span><?= esc(strtoupper($service['name'])) ?></span>
                <?php $heroServiceIndex++; ?>
            <?php endforeach; ?>
        </div>
        <a href="#layanan">GULIR UNTUK MENJELAJAH <span>↓</span></a>
    </div>
</section>

<section class="services section-pad" id="layanan">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> APA YANG KAMI KERJAKAN</p>
                <h2>Satu partner.<br><span><?= count($services) === 5 ? 'Lima' : esc((string) count($services)) ?> solusi.</span></h2>
            </div>
            <p class="section-intro">Kebutuhan teknologi Anda ditangani dengan perencanaan matang, pengerjaan rapi, dan komunikasi yang jelas.</p>
        </div>
        <div class="service-grid">
            <?php $serviceNumber = 0; ?>
            <?php foreach ($services as $service): ?>
                <a class="service-card" href="<?= site_url('layanan/' . $service['slug']) ?>">
                    <div class="service-top"><span><?= esc(str_pad((string) (++$serviceNumber), 2, '0', STR_PAD_LEFT)) ?></span><span class="service-arrow">↗</span></div>
                    <?php if (! empty($service['image_path'])): ?>
                        <div class="service-card-photo"><img src="<?= base_url($service['image_path']) ?>" alt="<?= esc($service['name']) ?>" loading="lazy"></div>
                    <?php else: ?>
                    <div class="service-icon" aria-hidden="true">
                        <?php if ($service['icon'] === 'eye'): ?>
                            <svg viewBox="0 0 48 48"><path d="M5 24s7-12 19-12 19 12 19 12-7 12-19 12S5 24 5 24Z"/><circle cx="24" cy="24" r="6"/></svg>
                        <?php elseif ($service['icon'] === 'sun'): ?>
                            <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="8"/><path d="M24 4v5m0 30v5M4 24h5m30 0h5M9.8 9.8l3.6 3.6m21.2 21.2 3.6 3.6m0-28.4-3.6 3.6m-21.2 21.2-3.6 3.6"/></svg>
                        <?php elseif ($service['icon'] === 'screen'): ?>
                            <svg viewBox="0 0 48 48"><rect x="6" y="9" width="36" height="25" rx="2"/><path d="M18 41h12m-6-7v7M13 16h22m-22 6h13"/></svg>
                        <?php elseif ($service['icon'] === 'queue'): ?>
                            <svg viewBox="0 0 48 48"><rect x="8" y="7" width="32" height="34" rx="3"/><path d="M16 17h16m-16 7h16m-16 7h9"/></svg>
                        <?php else: ?>
                            <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="5"/><circle cx="9" cy="11" r="4"/><circle cx="39" cy="11" r="4"/><circle cx="9" cy="37" r="4"/><circle cx="39" cy="37" r="4"/><path d="m20 21-8-7m16 7 8-7m-16 14-8 7m16-7 8 7"/></svg>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <h3><?= esc($service['name']) ?></h3>
                    <p><?= esc($service['short']) ?></p>
                    <span class="card-link">Lihat hasil pekerjaan <span>↗</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="about section-pad" id="tentang">
    <div class="container about-grid">
        <div class="about-visual">
            <div class="about-photo"></div>
            <div class="about-photo-tag"><span>PROSES KERJA</span><strong>Detail kecil,<br>hasil maksimal.</strong></div>
            <div class="about-lines"></div>
        </div>
        <div class="about-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> <?= esc(strtoupper($company['about_eyebrow'])) ?></p>
            <h2><?= esc($company['about_title']) ?><br><span><?= esc($company['about_accent']) ?></span></h2>
            <p class="about-lead"><?= esc($company['about_description']) ?></p>
            <div class="process-list">
                <div><span>01</span><p><strong>Konsultasi</strong><br>Pahami kebutuhan dan kondisi lokasi.</p></div>
                <div><span>02</span><p><strong>Rencana kerja</strong><br>Pilih perangkat dan lingkup pemasangan.</p></div>
                <div><span>03</span><p><strong>Instalasi & uji</strong><br>Pastikan sistem berfungsi sesuai rencana.</p></div>
            </div>
            <a class="button button-outline" href="#kontak">Mulai percakapan <span>↗</span></a>
        </div>
    </div>
</section>

<section class="invoice-lookup section-pad" id="invoice">
    <div class="container invoice-lookup-grid">
        <div>
            <p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> LANJUTKAN KONSULTASI</p>
            <h2>Cek invoice &<br><span>chat dengan admin.</span></h2>
            <p>Masukkan nomor invoice untuk melihat penawaran harga dan melanjutkan percakapan dengan admin.</p>
        </div>
        <form class="invoice-lookup-form" action="<?= site_url('invoice/search') ?>" method="post">
            <?= csrf_field() ?>
            <?php if (session()->getFlashdata('invoice_error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('invoice_error')) ?></div><?php endif; ?>
            <label>Nomor invoice<input name="invoice_number" required maxlength="32" placeholder="INV + kode invoice" autocomplete="off" autocapitalize="characters"></label>
            <button class="button button-lime" type="submit">Cari invoice <span>↗</span></button>
            <small>Simpan nomor invoice Anda agar dapat kembali ke percakapan ini.</small>
        </form>
    </div>
</section>

<section class="contact section-pad" id="kontak">
    <div class="container contact-grid">
        <div class="contact-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> <?= esc(strtoupper($company['contact_eyebrow'])) ?></p>
            <h2><?= esc($company['contact_title']) ?><br><span><?= esc($company['contact_accent']) ?></span></h2>
            <p><?= esc($company['contact_description']) ?></p>
            <div class="contact-details">
                <div><span class="detail-symbol">↗</span><a href="https://wa.me/<?= esc(preg_replace('/\D+/', '', $company['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer"><small>WHATSAPP</small><strong><?= esc($company['phone']) ?></strong></a></div>
                <div><span class="detail-symbol">@</span><a href="mailto:<?= esc($company['email']) ?>"><small>EMAIL</small><strong><?= esc($company['email']) ?></strong></a></div>
            </div>
        </div>
        <div class="contact-form-wrap">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?>
                <div class="alert alert-error"><strong>Periksa kembali:</strong><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form action="<?= site_url('permintaan') ?>" method="post" class="contact-form">
                <?= csrf_field() ?>
                <div class="form-title"><span>FORMULIR KONSULTASI</span><span>01 / 02</span></div>
                <label>Nama lengkap<input type="text" name="name" value="<?= esc(old('name')) ?>" placeholder="Nama Anda" required maxlength="100"></label>
                <div class="form-row">
                    <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required maxlength="150"></label>
                    <label>Nomor telepon<input type="tel" name="phone" value="<?= esc(old('phone')) ?>" placeholder="+62" required maxlength="25"></label>
                </div>
                <label>Layanan yang dibutuhkan
                    <select name="service" required>
                        <option value="">Pilih layanan</option>
                        <?php foreach ($services as $key => $service): ?>
                            <option value="<?= esc($key) ?>" <?= old('service') === $key ? 'selected' : '' ?>><?= esc($service['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Ceritakan kebutuhan Anda<textarea name="message" rows="4" placeholder="Lokasi, jumlah titik, kebutuhan khusus, atau pertanyaan Anda..." required maxlength="2000"><?= esc(old('message')) ?></textarea></label>
                <button class="button button-lime form-submit" type="submit">Kirim permintaan <span>↗</span></button>
                <p class="form-privacy">Informasi Anda hanya digunakan untuk menindaklanjuti permintaan ini.</p>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
