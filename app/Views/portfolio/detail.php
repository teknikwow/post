<?= $this->extend('layouts/site') ?>

<?= $this->section('content') ?>
<section class="portfolio-hero portfolio-detail-hero" id="top">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-line"></span> DETAIL PEKERJAAN</p>
        <p class="portfolio-breadcrumb"><a href="<?= site_url('/') ?>#layanan">Semua layanan</a> &nbsp; / &nbsp; <a href="<?= site_url('layanan/' . $project['category_slug']) ?>"><?= esc($project['category_name']) ?></a></p>
        <h1><?= esc($project['title']) ?></h1>
        <p><?= esc($project['location'] ?: $project['category_name']) ?><?php if (! empty($project['completed_at'])): ?> &nbsp; · &nbsp; Selesai <?= esc(date('d/m/Y', strtotime($project['completed_at']))) ?><?php endif; ?></p>
    </div>
</section>

<section class="portfolio-detail section-pad">
    <div class="container">
        <img class="portfolio-detail-image" src="<?= base_url($project['image_path']) ?>" alt="<?= esc($project['title']) ?>">
        <div class="portfolio-detail-copy">
            <div>
                <p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> <?= esc(strtoupper($project['category_name'])) ?></p>
                <h2>Ruang lingkup<br><span>pekerjaan.</span></h2>
            </div>
            <div>
                <p><?= nl2br(esc($project['description'])) ?></p>
                <a class="button button-lime" href="<?= site_url('/#kontak') ?>">Diskusikan kebutuhan Anda <span>↗</span></a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
