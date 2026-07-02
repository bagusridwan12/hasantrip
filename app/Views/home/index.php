<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 text-white">
                <div class="intro-wrap">
                    <h1 class="mb-4">Experience the <span style="color: #f7d58b;">Magic</span> of Bali</h1>
                    <p class="mb-4" style="font-size: 1.1rem; opacity: 0.9;">Where nature, culture, and adventure come together<br>to create unforgettable memories.</p>
                    <div class="row">
                        <div class="col-12">
                            <a href="<?= base_url('packages') ?>" class="btn btn-primary btn-lg rounded-pill px-5 text-white">Lihat Paket Tour</a>
                            <a href="https://wa.me/<?= esc(get_setting('contact_wa')) ?>?text=<?= urlencode(get_setting('contact_wa_message')) ?>" class="btn btn-outline-light btn-lg rounded-pill px-5 ml-2"><i class="fab fa-whatsapp"></i> Chat Admin</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="<?= base_url('assets/images/hero-slider-1.jpg?v=' . time()) ?>" alt="Bali" class="img-fluid rounded shadow-lg d-none d-lg-block" style="border: 5px solid white;">
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row mb-5 justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 class="section-title text-center mb-3">Paket Unggulan Kami</h2>
                <p>Wujudkan liburan impian Anda di Bali menjadi kenyataan! Temukan pesona alam, kekayaan budaya, dan ciptakan kenangan tak terlupakan bersama orang tercinta.</p>
            </div>
        </div>
        
        <div class="row">
            <?php if (!empty($featuredPackages)): ?>
                <?php foreach ($featuredPackages as $pkg): ?>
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
                    <p class="text-muted">Belum ada paket unggulan.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('packages') ?>" class="btn btn-primary rounded-pill px-5">Lihat Semua Paket</a>
        </div>
    </div>
</div>

<div class="untree_co-section bg-light">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <img src="<?= base_url('assets/images/hero-slider-2.jpg') ?>" alt="Image" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Mengapa Memilih HasanTrip?</h2>
                <div class="row mb-4">
                    <div class="col-12 mb-4">
                        <div class="d-flex">
                            <div class="mr-4">
                                <span class="icon-car h3 text-primary"></span>
                            </div>
                            <div>
                                <h4>Armada Nyaman & Terawat</h4>
                                <p>Mobil bersih, AC dingin, dan dirawat secara berkala untuk menjamin kenyamanan Anda.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="d-flex">
                            <div class="mr-4">
                                <span class="icon-person h3 text-primary"></span>
                            </div>
                            <div>
                                <h4>Driver Ramah & Berpengalaman</h4>
                                <p>Driver lokal kami paham rute terbaik dan siap menjadi guide sekaligus fotografer Anda.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
