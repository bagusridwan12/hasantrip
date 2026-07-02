<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="hero inner-page">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center pt-5">
            <div class="col-lg-8">
                <h1 class="text-white mb-3">Your Trusted Bali Travel Companion</h1>
                <p class="text-white-50">Discover Bali with comfort, safety, and unforgettable experiences.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row align-items-center justify-content-between mb-5">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <img src="<?= base_url('assets/images/about-us.jpeg') ?>?v=<?= time() ?>" alt="Tentang HasanTrip" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">HasanTrip</h2>
                <div class="mb-4" style="line-height: 1.8; color: #555;">
                    <?= nl2br(esc(get_setting('about_description'))) ?>
                </div>
                
                <h4 class="mt-4 mb-3 font-weight-bold">Visi & Misi</h4>
                <div style="line-height: 1.8; color: #555;">
                    <?= nl2br(esc(get_setting('about_visi_misi'))) ?>
                </div>
            </div>
        </div>

        <div class="row mt-5 pt-5 border-top text-center">
            <div class="col-md-4 mb-4">
                <div class="feature-box p-4 rounded shadow-sm border bg-white h-100">
                    <div class="icon-box mb-3 text-primary"><i class="fas fa-car fa-3x"></i></div>
                    <h5 class="font-weight-bold">Kendaraan Prima</h5>
                    <p class="text-muted small">Armada selalu dalam kondisi prima dan bersih demi kenyamanan di jalan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box p-4 rounded shadow-sm border bg-white h-100">
                    <div class="icon-box mb-3 text-primary"><i class="fas fa-user-tie fa-3x"></i></div>
                    <h5 class="font-weight-bold">Driver Profesional</h5>
                    <p class="text-muted small">Driver yang informatif, sabar, dan ramah siap menemani Anda menjelajah Bali.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box p-4 rounded shadow-sm border bg-white h-100">
                    <div class="icon-box mb-3 text-primary"><i class="fas fa-wallet fa-3x"></i></div>
                    <h5 class="font-weight-bold">Harga Transparan</h5>
                    <p class="text-muted small">Harga flat yang kami tawarkan tidak memiliki biaya tersembunyi (hidden cost).</p>
                </div>
            </div>
        </div>
        
        <!-- Gallery / Riwayat Tamu -->
        <?php if (!empty($guest_histories)): ?>
        <div class="row mt-5 pt-5 border-top">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Riwayat & Dokumentasi Tamu</h2>
            </div>
            
            <?php foreach ($guest_histories as $history): ?>
                <div class="col-12 col-lg-10 offset-lg-1 mb-5">
                    <div class="card shadow-sm border-0 rounded overflow-hidden">
                        <div class="row no-gutters align-items-center">
                            <div class="col-md-4 text-center bg-light">
                                <img src="<?= base_url('assets/images/guests/' . $history['image']) ?>" class="img-fluid p-2" alt="Dokumentasi Tamu" style="max-height: 250px; object-fit: contain;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body p-4 p-md-5">
                                    <p class="card-text text-muted font-italic mb-0" style="font-size: 1rem; line-height: 1.8;">"<?= nl2br(esc($history['description'])) ?>"</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
