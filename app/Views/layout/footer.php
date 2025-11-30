<?php
    $companyName = 'MADANI YATSI CREATIVE';
?>
<footer class="app-footer mt-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-5">
                <div class="footer-brand h5 mb-3"><?= esc($companyName) ?></div>
                <p class="mb-0">Menghubungkan ide, desain, dan teknologi untuk menghadirkan pengalaman digital yang berdampak bagi pengguna maupun mitra.</p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold mb-2">Navigasi</div>
                <div class="footer-links">
                    <a href="<?= base_url() ?>">Beranda</a>
                    <a href="<?= base_url('news') ?>">News</a>
                    <a href="<?= base_url('about') ?>">About</a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold mb-2">Bantuan</div>
                <div class="footer-links">
                    <a href="<?= base_url('contact') ?>">Kontak</a>
                    <a href="<?= base_url('faqs') ?>">FAQ</a>
                </div>
            </div>
        </div>
        <div class="footer-meta text-center pt-4 mt-4 border-top border-light border-opacity-10">
            &copy; <?= date('Y') ?> <?= esc($companyName) ?>. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>