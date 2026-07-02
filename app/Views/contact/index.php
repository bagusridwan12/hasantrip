<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="hero inner-page">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center pt-5">
            <div class="col-lg-8">
                <h1 class="text-white mb-3">Hubungi Kami</h1>
                <p class="text-white-50">Silakan hubungi kami untuk informasi lebih lanjut atau booking paket tour.</p>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="contact-info bg-white p-4 p-md-5 rounded shadow-sm border h-100">
                    <h3 class="mb-4 font-weight-bold">Informasi Kontak</h3>
                    <ul class="list-unstyled mb-5">
                        <li class="d-flex mb-4">
                            <div class="icon-box mr-4 text-primary"><i class="fas fa-map-marker-alt fa-2x"></i></div>
                            <div>
                                <h5>Lokasi Kami</h5>
                                <p class="text-muted m-0"><?= esc(get_setting('contact_location')) ?></p>
                            </div>
                        </li>
                        <li class="d-flex mb-4">
                            <div class="icon-box mr-4 text-primary"><i class="fab fa-whatsapp fa-2x"></i></div>
                            <div>
                                <h5>WhatsApp</h5>
                                <p class="text-muted m-0">+<?= preg_replace('/(\d{2})(\d{3})(\d{4})(\d{4})/', '$1 $2-$3-$4', esc(get_setting('contact_wa'))) ?></p>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="icon-box mr-4 text-primary"><i class="fas fa-clock fa-2x"></i></div>
                            <div>
                                <h5>Jam Operasional</h5>
                                <p class="text-muted m-0"><?= esc(get_setting('contact_hours')) ?></p>
                            </div>
                        </li>
                    </ul>
                    
                    <a href="https://wa.me/<?= esc(get_setting('contact_wa')) ?>?text=<?= urlencode(get_setting('contact_wa_message')) ?>" target="_blank" class="btn btn-success btn-block py-3 font-weight-bold text-white shadow">
                        <i class="fab fa-whatsapp mr-2"></i> Kirim Pesan WhatsApp
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Peta Google Maps Asli -->
                <div class="map-wrap rounded shadow-sm border overflow-hidden h-100 position-relative" style="min-height: 400px; background-color: #e9ecef;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1010294.4925763943!2d114.50532454522967!3d-8.455471465241775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd141d3e8100fa1%3A0x24910fb14b24e690!2sBali!5e0!3m2!1sen!2sid!4v1718000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0; position: absolute; top:0; left:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    
                    <div class="position-absolute w-100" style="bottom: 0; left: 0;">
                        <div class="bg-white p-3 m-3 rounded shadow-sm border text-center" style="opacity: 0.95;">
                            <h6 class="mb-1 font-weight-bold text-dark"><i class="fas fa-map-marker-alt text-primary mr-2"></i>HasanTrip Bali</h6>
                            <p class="text-muted small mb-0"><?= esc(get_setting('contact_map_text')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
