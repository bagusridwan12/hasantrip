<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="hero inner-page">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center pt-5">
            <div class="col-lg-8">
                <h1 class="text-white mb-3">Daftar Paket Tour Bali</h1>
                <p class="text-white-50">Pilih destinasi impian Anda, kami siap mengantarkannya.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $pkg): ?>
                    <div class="col-6 col-sm-6 col-md-6 col-lg-4 mb-4">
                        <div class="media-1">
                            <?php 
                                $images = [];
                                if (!empty($pkg['image_main'])) $images[] = $pkg['image_main'];
                                if (!empty($pkg['image_2'])) $images[] = $pkg['image_2'];
                                if (!empty($pkg['image_3'])) $images[] = $pkg['image_3'];
                                if (!empty($pkg['image_4'])) $images[] = $pkg['image_4'];
                                if (!empty($pkg['image_5'])) $images[] = $pkg['image_5'];
                                if (!empty($pkg['image_6'])) $images[] = $pkg['image_6'];
                                if (!empty($pkg['image_7'])) $images[] = $pkg['image_7'];
                            ?>
                            <?php if (count($images) > 1): ?>
                                <div class="owl-package-card owl-carousel mb-3">
                                    <?php foreach ($images as $img): ?>
                                        <div class="d-block">
                                            <img src="<?= base_url($img) ?>" alt="Image" class="img-fluid rounded">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <a href="<?= base_url('packages/' . $pkg['slug']) ?>" class="d-block mb-3">
                                    <img src="<?= $pkg['image_main'] ? base_url($pkg['image_main']) : base_url('assets/images/hero-slider-1.jpg') ?>" alt="Image" class="img-fluid rounded">
                                </a>
                            <?php endif; ?>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div><span class="badge badge-info"><?= esc(ucfirst($pkg['category'])) ?></span></div>
                                <div class="price"><span><?= (isset($pkg['currency']) && $pkg['currency'] == 'USD') ? '$' . number_format($pkg['price'], 2, '.', ',') : 'Rp ' . number_format($pkg['price'], 0, ',', '.') ?></span></div>
                            </div>
                            <h3 class="mb-1"><a href="<?= base_url('packages/' . $pkg['slug']) ?>" class="text-dark font-weight-bold"><?= esc($pkg['name']) ?></a></h3>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <span class="mr-3"><i class="far fa-clock mr-1"></i> <?= esc($pkg['duration']) ?></span>
                                <span><i class="fas fa-users mr-1"></i> Max 4 Orang</span>
                            </div>
                            <p class="mb-3 text-muted" style="font-size: 0.9rem;"><?= character_limiter(strip_tags($pkg['description']), 80) ?></p>
                            <a href="<?= base_url('packages/' . $pkg['slug']) ?>" class="btn btn-outline-primary btn-sm rounded-pill btn-block">Detail Paket</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted text-lg">Belum ada paket wisata yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
