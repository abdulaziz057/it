<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita Codeigniter</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>" />
</head>

<body class="app-shell">

    <?= $this->include('layout/navbar') ?>
    <?php if (! isset($showHeader) || $showHeader !== false): ?>
        <?= $this->include('layout/header') ?>
    <?php endif; ?>

    <main class="app-main">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS bundle -->
    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        // Fallback untuk navbar toggle jika Bootstrap tidak bekerja
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('#navbarNav');
            
            if (navbarToggler && navbarCollapse) {
                navbarToggler.addEventListener('click', function(e) {
                    e.preventDefault();
                    navbarCollapse.classList.toggle('show');
                    const isExpanded = navbarCollapse.classList.contains('show');
                    navbarToggler.setAttribute('aria-expanded', isExpanded);
                });
                
                // Tutup menu saat klik di luar
                document.addEventListener('click', function(e) {
                    if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
                        navbarCollapse.classList.remove('show');
                        navbarToggler.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // Scroll Animation dengan Intersection Observer
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Tambahkan class fade-in-on-scroll ke elemen yang ingin di-animate
            const animateElements = document.querySelectorAll('.home-featured-card, .home-latest-card, .news-card, .card-surface, .sidebar-card');
            animateElements.forEach((el, index) => {
                el.classList.add('fade-in-on-scroll');
                el.style.transitionDelay = (index * 0.1) + 's';
                observer.observe(el);
            });

            // Navbar scroll effect
            const navbar = document.querySelector('.app-navbar');
            if (navbar) {
                let lastScroll = 0;
                window.addEventListener('scroll', function() {
                    const currentScroll = window.pageYOffset;
                    if (currentScroll > 50) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                    lastScroll = currentScroll;
                });
            }
        });
    </script>

</body>

</html>
