<?= $this->extend('layouts/site') ?>

<?= $this->section('content') ?>
<section class="portfolio-hero" id="top">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-line"></span> PORTOFOLIO LAYANAN</p>
        <p class="portfolio-breadcrumb"><a href="<?= site_url('/') ?>#layanan">Semua layanan</a> &nbsp; / &nbsp; <?= esc($category['name']) ?></p>
        <h1><?= esc($category['name']) ?></h1>
        <p><?= esc($category['description']) ?></p>
        <?php if (! empty($category['image_path'])): ?><img class="portfolio-category-cover" src="<?= base_url($category['image_path']) ?>" alt="<?= esc($category['name']) ?>" loading="lazy"><?php endif; ?>
    </div>
</section>

<section class="portfolio-list section-pad">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> HASIL PEKERJAAN</p>
                <h2>Proyek yang<br><span>telah kami kerjakan.</span></h2>
            </div>
            <p class="section-intro"><?= esc((string) count($projects)) ?> pekerjaan pada kategori <?= esc($category['name']) ?>.</p>
        </div>
        <?php if ($projects === []): ?>
            <div class="portfolio-empty">Portofolio untuk kategori ini akan ditampilkan di sini setelah ditambahkan melalui dashboard admin.</div>
        <?php else: ?>
            <div class="portfolio-grid">
                <?php foreach ($projects as $project): ?>
                    <a class="portfolio-card" href="<?= site_url('proyek/' . $project['id']) ?>">
                        <div class="portfolio-card-image">
                            <img src="<?= base_url($project['image_path']) ?>" alt="<?= esc($project['title']) ?>" loading="lazy">
                            <span>LIHAT DETAIL ↗</span>
                        </div>
                        <div class="portfolio-card-copy">
                            <p><?= esc($project['location'] ?: $category['name']) ?><?php if (! empty($project['completed_at'])): ?> &nbsp; · &nbsp; <?= esc(date('d/m/Y', strtotime($project['completed_at']))) ?><?php endif; ?></p>
                            <h2><?= esc($project['title']) ?></h2>
                            <div class="portfolio-card-description"><?= esc($project['description']) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a class="button button-outline portfolio-back" href="<?= site_url('/') ?>#layanan">← Kembali ke semua solusi</a>
    </div>
</section>
<?= $this->endSection() ?>
