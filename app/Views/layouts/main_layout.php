<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($seo['title'] ?? 'HasanTrip — Wisata Bali') ?></title>
    
    <!-- Meta SEO -->
    <meta name="description" content="<?= esc($seo['description'] ?? '') ?>">
    <meta name="keywords" content="<?= esc($seo['keywords'] ?? '') ?>">
    <meta property="og:title" content="<?= esc($seo['title'] ?? '') ?>">
    <meta property="og:description" content="<?= esc($seo['description'] ?? '') ?>">
    <meta property="og:image" content="<?= esc($seo['og_image'] ?? base_url('favicon.png')) ?>">
    <meta property="og:type" content="website">
    
    <link rel="shortcut icon" href="<?= base_url('favicon.png') ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS dari template -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.carousel.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.theme.default.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/fonts/icomoon/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/fonts/flaticon/font/flaticon.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <!-- Custom CSS HasanTrip -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/hasantrip.css?v=' . time()) ?>">
</head>

<body>

    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close">
                <span class="icofont-close js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>

    <nav class="site-nav">
        <div class="container">
            <div class="site-navigation">
                <a href="<?= base_url() ?>" class="logo m-0">HasanTrip <span class="text-primary">.</span></a>

                <ul class="js-clone-nav d-none d-lg-inline-block text-left site-menu float-right">
                    <li class="<?= uri_string() == '' ? 'active' : '' ?>"><a href="<?= base_url() ?>">Home</a></li>
                    <li class="<?= strpos(uri_string(), 'packages') === 0 ? 'active' : '' ?>"><a href="<?= base_url('packages') ?>">Paket Tour</a></li>
                    <li class="<?= uri_string() == 'about' ? 'active' : '' ?>"><a href="<?= base_url('about') ?>">Tentang Kami</a></li>
                    <li class="<?= uri_string() == 'contact' ? 'active' : '' ?>"><a href="<?= base_url('contact') ?>">Hubungi Kami</a></li>
                </ul>

                <a href="#" class="burger ml-auto float-right site-menu-toggle js-menu-toggle d-inline-block d-lg-none light" data-toggle="collapse" data-target="#main-navbar">
                    <span></span>
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTENT SLOT -->
    <?= $this->renderSection('content') ?>

    <div class="site-footer">
        <div class="inner first">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-5">
                        <div class="widget">
                            <h3 class="heading">HasanTrip.</h3>
                            <p>Layanan transport sewa mobil dan guide wisata terbaik di Bali. Memberikan kenyamanan dengan harga terjangkau.</p>
                        </div>
                        <div class="widget">
                            <ul class="list-unstyled social">
                                <li><a href="#"><span class="icon-instagram"></span></a></li>
                                <li><a href="https://www.facebook.com/share/1CiCEbkvGS/" target="_blank"><span class="icon-facebook"></span></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 pl-lg-5">
                        <div class="widget">
                            <h3 class="heading">Navigasi</h3>
                            <ul class="links list-unstyled">
                                <li><a href="<?= base_url() ?>">Home</a></li>
                                <li><a href="<?= base_url('packages') ?>">Paket Tour</a></li>
                                <li><a href="<?= base_url('about') ?>">Tentang Kami</a></li>
                                <li><a href="<?= base_url('contact') ?>">Kontak</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="widget">
                            <h3 class="heading">Hubungi Kami</h3>
                            <ul class="list-unstyled quick-info links">
                                <li class="phone"><a href="https://wa.me/<?= esc(get_setting('contact_wa')) ?>?text=<?= urlencode(get_setting('contact_wa_message')) ?>"><i class="fab fa-whatsapp"></i> +<?= preg_replace('/(\d{2})(\d{3})(\d{4})(\d{4})/', '$1 $2-$3-$4', esc(get_setting('contact_wa'))) ?></a></li>
                                <li class="address"><a href="#"><i class="fas fa-map-marker-alt"></i> <?= esc(get_setting('contact_location')) ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="inner dark">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-8 mb-3 mb-md-0 mx-auto">
                        <p>Copyright &copy; <?= date('Y') ?> HasanTrip. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= base_url('assets/js/jquery-3.4.1.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/owl.carousel.min.js') ?>"></script>
    
    <!-- Template js -->
    <script src="<?= base_url('assets/js/custom.js?v=2') ?>"></script>
    
    <!-- HasanTrip Custom JS & CSS Cache Buster -->
    <script src="<?= base_url('assets/js/hasantrip.js') ?>"></script>
    
    <script>
        $(document).ready(function() {
            if ($('.owl-package-card').length > 0) {
                var owlPackage = $('.owl-package-card').owlCarousel({
                    loop: false,
                    rewind: true,
                    autoHeight: true,
                    margin: 0,
                    autoplay: false,
                    smartSpeed: 800,
                    items: 1,
                    nav: true,
                    dots: true,
                    navText: [
                        '<span class="nav-btn-icon"><i class="fas fa-chevron-left"></i></span>',
                        '<span class="nav-btn-icon"><i class="fas fa-chevron-right"></i></span>'
                    ]
                });

                // Force slide on click
                $(document).on('click', '.owl-package-card .owl-prev', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).closest('.owl-package-card').trigger('prev.owl.carousel');
                });
                $(document).on('click', '.owl-package-card .owl-next', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).closest('.owl-package-card').trigger('next.owl.carousel');
                });
                
                // Slide to next image when the image itself is clicked
                $(document).on('click', '.owl-package-card .owl-stage', function(e) {
                    e.preventDefault();
                    $(this).closest('.owl-package-card').trigger('next.owl.carousel');
                });
            }
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
