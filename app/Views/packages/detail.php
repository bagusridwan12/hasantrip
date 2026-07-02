<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="hero inner-page" style="<?= $package['image_main'] ? 'background-image: url('.base_url($package['image_main']).'); background-position: center; background-size: cover;' : '' ?>">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center pt-5">
            <div class="col-lg-8">
                <span class="badge badge-primary mb-3 px-3 py-2" style="font-size: 1rem;"><?= esc(ucfirst($package['category'])) ?></span>
                <h1 class="text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"><?= esc($package['name']) ?></h1>
                <div class="d-flex justify-content-center align-items-center text-white" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                    <span class="mr-4"><i class="far fa-clock mr-1"></i> <?= esc($package['duration']) ?></span>
                    <span><i class="fas fa-users mr-1"></i> Max 4 Orang</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="content-box bg-white p-4 p-md-5 rounded shadow-sm border mb-5">
                    
                    <?php 
                        $images = [];
                        if (!empty($package['image_main'])) $images[] = $package['image_main'];
                        if (!empty($package['image_2'])) $images[] = $package['image_2'];
                        if (!empty($package['image_3'])) $images[] = $package['image_3'];
                        if (!empty($package['image_4'])) $images[] = $package['image_4'];
                        if (!empty($package['image_5'])) $images[] = $package['image_5'];
                        if (!empty($package['image_6'])) $images[] = $package['image_6'];
                        if (!empty($package['image_7'])) $images[] = $package['image_7'];
                    ?>
                    <?php if (count($images) > 1): ?>
                        <div class="owl-single owl-carousel mb-5">
                            <?php foreach ($images as $img): ?>
                                <img src="<?= base_url($img) ?>" alt="Paket Foto" class="img-fluid rounded">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <h3 class="mb-4 font-weight-bold">Deskripsi Paket</h3>
                    <p style="line-height: 1.8; color: #555;"><?= nl2br(esc($package['description'])) ?></p>

                    <div class="row mt-5">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h4 class="font-weight-bold mb-3 text-success"><i class="fas fa-check-circle mr-2"></i>Termasuk</h4>
                            <ul class="list-unstyled">
                                <?php 
                                    $inclusions = json_decode($package['inclusions'], true) ?? [];
                                    if(empty($inclusions)): 
                                ?>
                                    <li class="text-muted">Tidak ada data.</li>
                                <?php else: ?>
                                    <?php foreach($inclusions as $inc): ?>
                                        <li class="mb-2"><i class="fas fa-check text-success mr-2"></i> <?= esc($inc) ?></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h4 class="font-weight-bold mb-3 text-danger"><i class="fas fa-times-circle mr-2"></i>Tidak Termasuk</h4>
                            <ul class="list-unstyled">
                                <?php 
                                    $exclusions = json_decode($package['exclusions'], true) ?? [];
                                    if(empty($exclusions)): 
                                ?>
                                    <li class="text-muted">Tidak ada data.</li>
                                <?php else: ?>
                                    <?php foreach($exclusions as $exc): ?>
                                        <li class="mb-2"><i class="fas fa-times text-danger mr-2"></i> <?= esc($exc) ?></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <?php 
                    $itinerary = json_decode($package['itinerary'], true) ?? [];
                    if(!empty($itinerary)): 
                ?>
                <div class="content-box bg-white p-4 p-md-5 rounded shadow-sm border mb-5">
                    <h3 class="mb-4 font-weight-bold">Itinerary Perjalanan</h3>
                    <div class="timeline">
                        <?php foreach($itinerary as $it): ?>
                            <div class="d-flex mb-3 align-items-start">
                                <div class="bg-primary text-white rounded px-2 py-1 mr-3 text-center" style="min-width: 70px; font-weight:bold;">
                                    <?= esc($it['time']) ?>
                                </div>
                                <div class="pt-1">
                                    <h5 class="m-0 text-dark"><?= esc($it['activity']) ?></h5>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($package['image_2'] || $package['image_3'] || $package['image_4'] || $package['image_5'] || $package['image_6'] || $package['image_7']): ?>
                <div class="content-box bg-white p-4 p-md-5 rounded shadow-sm border">
                    <h3 class="mb-4 font-weight-bold">Galeri Tambahan</h3>
                    <div class="row">
                        <?php if($package['image_2']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_2']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                        <?php if($package['image_3']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_3']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                        <?php if($package['image_4']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_4']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                        <?php if($package['image_5']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_5']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                        <?php if($package['image_6']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_6']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                        <?php if($package['image_7']): ?>
                            <div class="col-md-6 mb-3"><img src="<?= base_url($package['image_7']) ?>" class="img-fluid rounded shadow-sm"></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4 pl-lg-5">
                <div class="booking-widget bg-white p-4 rounded shadow-sm border sticky-top" style="top: 100px;">
                    <h3 class="font-weight-bold text-dark mb-2">Harga Paket</h3>
                    <div class="price text-primary font-weight-bold mb-1" style="font-size: 2rem;">
                        <?= (isset($package['currency']) && $package['currency'] == 'USD') ? '$' . number_format($package['price'], 2, '.', ',') : 'Rp ' . number_format($package['price'], 0, ',', '.') ?>
                    </div>
                    <p class="text-muted small mb-4"><?= esc($package['price_note']) ?></p>

                    <hr>
                    
                    <p class="text-dark font-weight-bold mb-3">Ingin booking paket ini?</p>
                    <p class="small text-muted mb-4">Kami melayani pemesanan dengan mudah dan cepat melalui WhatsApp. Anda bisa langsung chat admin kami untuk mengecek ketersediaan jadwal.</p>
                    
                    <?php 
                        $waNumber = get_setting('contact_wa');
                        $waMessage = urlencode(get_setting('contact_wa_message') . "\n\n(Tertarik dengan paket: *" . $package['name'] . "*)");
                        $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";
                    ?>

                    <a href="<?= $waLink ?>" target="_blank" class="btn btn-success btn-block py-3 font-weight-bold" style="font-size: 1.1rem; border-radius: 50px;">
                        <i class="fab fa-whatsapp mr-2"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
