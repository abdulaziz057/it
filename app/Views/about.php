<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>
<?php
    $companyName = 'MADANI YATSI CREATIVE';

    $resolveAsset = static function ($candidates) {
        $candidates = (array) $candidates;

        foreach ($candidates as $candidate) {
            $relative = ltrim($candidate, '/');
            $path     = FCPATH . $relative;

            if (is_file($path)) {
                $version = filemtime($path);

                return [
                    'exists'   => true,
                    'relative' => $relative,
                    'url'      => base_url($relative) . '?v=' . $version,
                ];
            }
        }

        $relative = ltrim($candidates[0], '/');

        return [
            'exists'   => false,
            'relative' => $relative,
            'url'      => base_url($relative) . '?v=' . time(),
        ];
    };

    $bannerAsset = $resolveAsset(['media/banner.png', 'media/baner.png', 'banner.png', 'baner.png']);
    $logoAsset   = $resolveAsset(['media/logoPT.png', 'logoPT.png']);

    $makeInitials = static function (string $text, int $length = 2): string {
        $text = trim($text);

        if ($text === '') {
            return 'MY';
        }

        $parts   = preg_split('/\s+/', $text);
        $letters = '';

        foreach ($parts as $part) {
            $letters .= function_exists('mb_substr') ? mb_substr($part, 0, 1, 'UTF-8') : substr($part, 0, 1);

            if (strlen($letters) >= $length) {
                break;
            }
        }

        $letters = strtoupper(substr($letters, 0, $length));

        return $letters !== '' ? $letters : 'MY';
    };

    $stats = [
        [
            'value' => '120+',
            'label' => 'Proyek Digital',
            'desc'  => 'Produk kreatif dan solusi teknologi diluncurkan bersama klien nasional.',
        ],
        [
            'value' => '45',
            'label' => 'Talenta Ahli',
            'desc'  => 'Tim lintas disiplin dengan fokus pada pengalaman digital end-to-end.',
        ],
        [
            'value' => '98%',
            'label' => 'Kepuasan Klien',
            'desc'  => 'Kolaborasi jangka panjang yang terjaga melalui komunikasi adaptif.',
        ],
    ];

    $coreValues = [
        [
            'title' => 'Kolaboratif',
            'desc'  => 'Sinergi antardivisi membuat laju inovasi merata dari strategi hingga eksekusi.',
        ],
        [
            'title' => 'Data-Driven',
            'desc'  => 'Setiap keputusan berbasis insight agar solusi yang diambil relevan dan terukur.',
        ],
        [
            'title' => 'Berdaya Guna',
            'desc'  => 'Produk fokus pada dampak nyata: membantu bisnis tumbuh dan pengguna merasa terbantu.',
        ],
    ];

    $milestones = [
        [
            'year'  => '2016',
            'title' => 'Awal Perjalanan',
            'desc'  => 'Tim kecil YAMA Creative merampungkan proyek kampanye digital perdana.',
        ],
        [
            'year'  => '2018',
            'title' => 'Formalisasi Perusahaan',
            'desc'  => $companyName . ' resmi berdiri dan mulai membangun lini layanan terpadu.',
        ],
        [
            'year'  => '2021',
            'title' => 'Ekspansi Layanan',
            'desc'  => 'Menambah divisi produk dan teknologi untuk mendukung skalabilitas klien.',
        ],
        [
            'year'  => '2024',
            'title' => 'Penguatan Budaya',
            'desc'  => 'Mengadopsi sistem kerja hybrid dan playbook kolaborasi lintas divisi.',
        ],
    ];

    $divisiList = ['Direktur Utama', 'IT', 'HR', 'Produksi', 'Marketing'];
    $divisiLabels = [
        'Direktur Utama' => 'Direktur Utama',
        'IT'             => 'IT (Information Technology)',
        'HR'             => 'HR (Human Resource)',
        'Produksi'       => 'Produksi',
        'Marketing'      => 'Marketing',
        'Lainnya'        => 'Divisi Pendukung',
    ];

    $groupedPegawai = [];

    foreach ($pegawai ?? [] as $pegawaiItem) {
        $divisi = $pegawaiItem['divisi'] ?? 'Lainnya';

        $groupedPegawai[$divisi][] = $pegawaiItem;

        if (! in_array($divisi, $divisiList, true) && $divisi !== 'Lainnya') {
            $divisiList[] = $divisi;
        }
    }

    if (isset($groupedPegawai['Lainnya']) && ! in_array('Lainnya', $divisiList, true)) {
        $divisiList[] = 'Lainnya';
    }

    $resolvePhoto = static function (?string $path) {
        if (empty($path)) {
            return ['exists' => false, 'url' => ''];
        }

        $relative = ltrim($path, '/');
        $fullPath = FCPATH . $relative;

        if (! is_file($fullPath)) {
            $altPath = FCPATH . 'uploads/' . basename($relative);

            if (is_file($altPath)) {
                $relative = 'uploads/' . basename($relative);
                $fullPath = $altPath;
            }
        }

        if (! is_file($fullPath)) {
            return ['exists' => false, 'url' => ''];
        }

        $version = filemtime($fullPath);

        return [
            'exists' => true,
            'url'    => base_url($relative) . '?v=' . $version,
        ];
    };

    $companyInitials = $makeInitials($companyName);
?>
<style>
.page-about {
    position: relative;
}
.page-about::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 12% 18%, rgba(139, 92, 246, 0.12), transparent 48%),
        radial-gradient(circle at 86% 16%, rgba(34, 211, 238, 0.2), transparent 50%);
    opacity: 0.85;
    pointer-events: none;
}
.page-about > .container {
    position: relative;
    z-index: 1;
    padding-bottom: 4rem !important;
}
.about-hero {
    position: relative;
    border-radius: 32px;
    overflow: hidden;
    background: linear-gradient(140deg, #0b1220, #111e3b);
    box-shadow: 0 28px 56px rgba(15, 23, 42, 0.42);
    margin-bottom: 3.5rem;
}
.about-hero--split {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
    align-items: stretch;
    min-height: clamp(380px, 52vw, 580px);
}
.about-hero__visual {
    position: relative;
    overflow: hidden;
}
.about-hero__visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.about-hero__visual::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(110deg, rgba(11, 17, 30, 0.05) 0%, rgba(11, 17, 30, 0.45) 40%, rgba(11, 17, 30, 0.85) 100%);
}
.about-hero__visual-fallback {
    width: 100%;
    height: 100%;
    background:
        radial-gradient(circle at 22% 35%, rgba(34, 211, 238, 0.32), transparent 62%),
        linear-gradient(135deg, #1e3a8a, #0f172a);
}
.about-hero__content {
    position: relative;
    z-index: 1;
    padding: clamp(40px, 6vw, 72px);
    display: grid;
    gap: 1.4rem;
    align-content: center;
    color: rgba(226, 232, 240, 0.92);
}
.about-hero__brand {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
}
.about-hero__brand img,
.about-hero__brand .about-hero__brand-initials {
    width: clamp(56px, 5vw, 72px);
    height: clamp(56px, 5vw, 72px);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(148, 163, 184, 0.18);
    display: grid;
    place-items: center;
    padding: 10px;
    box-shadow: 0 16px 32px rgba(15, 23, 42, 0.28);
}
.about-hero__brand img {
    object-fit: contain;
}
.about-hero__brand-initials {
    font-weight: 700;
    letter-spacing: 0.12em;
    color: #f8fafc;
    font-size: 18px;
}
.about-hero__brand span {
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #f8fafc;
    text-transform: uppercase;
    font-size: clamp(0.95rem, 1.2vw, 1.15rem);
}
.about-hero__eyebrow {
    font-size: clamp(0.9rem, 1.2vw, 1.1rem);
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: rgba(45, 212, 191, 0.9);
}
.about-hero__title {
    margin: 0;
    font-size: clamp(28px, 5.5vw, 56px);
    font-weight: 700;
    color: #ffffff;
    line-height: 1.25;
}
.about-hero__lead {
    margin: 0;
    color: rgba(226, 232, 240, 0.84);
    line-height: 1.7;
    font-size: clamp(1rem, 1.3vw, 1.2rem);
}
.about-hero__chips {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    margin-top: 0.5rem;
}
.about-hero__chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    background: rgba(79, 70, 229, 0.18);
    color: rgba(226, 232, 240, 0.92);
    font-size: 0.85rem;
    font-weight: 600;
}
.about-hero__chip::before {
    content: "✦";
    font-size: 0.8rem;
    color: rgba(34, 211, 238, 0.75);
}
.about-hero__cta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
    margin-top: 0.5rem;
}
.btn-pill {
    border-radius: 999px;
    padding: 0.65rem 1.6rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    text-decoration: none;
}
.btn-pill--primary {
    background: linear-gradient(135deg, #1d4ed8, #16a34a);
    color: #fff;
    border: none;
    box-shadow: 0 18px 36px rgba(37, 99, 235, 0.35);
}
.btn-pill--primary:hover {
    color: #fff;
    background: linear-gradient(135deg, #1e40af, #15803d);
}
.btn-pill--ghost {
    background: rgba(148, 163, 184, 0.12);
    border: 1px solid rgba(148, 163, 184, 0.35);
    color: rgba(226, 232, 240, 0.9);
}
.btn-pill:hover {
    text-decoration: none;
}
.btn-pill--ghost:hover {
    color: #ffffff;
    background: rgba(148, 163, 184, 0.22);
}
.metric-card {
    background: rgba(248, 250, 255, 0.96);
    border-radius: 24px;
    padding: 24px;
    box-shadow: 0 22px 38px rgba(15, 23, 42, 0.1);
    border: 1px solid rgba(148, 163, 184, 0.18);
    height: 100%;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.metric-card__value {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 700;
    color: var(--brand-primary);
}
.metric-card__label {
    color: var(--brand-dark);
    font-weight: 600;
    margin-bottom: 4px;
    font-size: clamp(1rem, 1.1vw, 1.15rem);
}
.metric-card__desc {
    color: var(--text-muted);
    margin-bottom: 0;
    font-size: clamp(0.9rem, 1vw, 1rem);
}
.about-story {
    margin-top: 3rem;
    margin-bottom: 3rem;
}
.story-card,
.values-card {
    background: var(--surface-foreground);
    border-radius: 26px;
    padding: clamp(24px, 4vw, 32px);
    box-shadow: 0 24px 44px rgba(15, 23, 42, 0.1);
    border: 1px solid rgba(148, 163, 184, 0.15);
    height: 100%;
}
.story-card h2 {
    font-size: clamp(22px, 3vw, 32px);
    font-weight: 700;
    margin-bottom: 14px;
    color: var(--brand-dark);
}
.story-card p {
    color: var(--text-muted);
    margin-bottom: 0;
    font-size: clamp(1rem, 1.1vw, 1.1rem);
    line-height: 1.7;
}
.values-card h3 {
    font-size: clamp(20px, 2.5vw, 28px);
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--brand-dark);
}
.values-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 18px;
}
.values-list li {
    display: grid;
    gap: 6px;
    border-left: 4px solid var(--brand-secondary);
    padding-left: 16px;
}
.values-list strong {
    color: var(--brand-dark);
    font-size: 18px;
}
.values-list span {
    color: var(--text-muted);
    font-size: 15px;
}
.section-heading {
    margin-bottom: 28px;
}
.section-heading__label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 600;
    color: var(--brand-primary);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}
.section-heading__title {
    font-size: clamp(26px, 3.6vw, 34px);
    font-weight: 700;
    color: var(--brand-dark);
    margin-top: 8px;
    margin-bottom: 12px;
}
.section-heading__lead {
    color: var(--text-muted);
    max-width: 620px;
    margin-bottom: 0;
}
.tag-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
}
.tag-chip--primary {
    background: rgba(59, 130, 246, 0.14);
    color: var(--brand-primary);
}
.tag-chip--success {
    background: rgba(16, 185, 129, 0.16);
    color: #0f766e;
}
.timeline {
    display: grid;
    gap: 18px;
}
.timeline__item {
    position: relative;
    padding: 20px 24px 20px 74px;
    background: var(--surface-foreground);
    border-radius: 20px;
    box-shadow: 0 22px 38px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(148, 163, 184, 0.18);
}
.timeline__item::before {
    content: attr(data-year);
    position: absolute;
    top: 50%;
    left: 24px;
    transform: translateY(-50%);
    font-weight: 700;
    color: var(--brand-primary);
    background: rgba(59, 130, 246, 0.14);
    padding: 8px 14px;
    border-radius: 14px;
}
.timeline__item h4 {
    font-size: 18px;
    font-weight: 600;
    color: var(--brand-dark);
    margin-bottom: 6px;
}
.timeline__item p {
    margin-bottom: 0;
    color: var(--text-muted);
}
.about-structure {
    margin-top: 2.5rem;
    margin-bottom: 3rem;
}
.division-group {
    margin-bottom: 3.5rem;
}
.division-group:last-child {
    margin-bottom: 0;
}
.division-group__header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}
.division-group__title {
    font-size: clamp(18px, 2.2vw, 26px);
    font-weight: 700;
    color: var(--brand-dark);
    margin-bottom: 0;
}
.division-group__info {
    font-size: clamp(0.9rem, 1vw, 1rem);
    color: var(--text-muted);
    margin-bottom: 0;
}
.team-card {
    background: var(--surface-foreground);
    border-radius: 22px;
    box-shadow: 0 24px 44px rgba(15, 23, 42, 0.12);
    border: 1px solid rgba(148, 163, 184, 0.18);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    margin-bottom: 0.5rem;
}
.team-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 22px 42px rgba(15, 23, 42, 0.12);
}
.team-card__media {
    position: relative;
    background: rgba(224, 231, 255, 0.5);
    padding-top: 100%;
    border-radius: 16px;
    overflow: hidden;
}
.team-card__media img,
.team-card__media .team-card__placeholder {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}
.team-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
}
.team-card__placeholder {
    display: grid;
    place-items: center;
    color: var(--brand-primary);
    font-weight: 700;
    font-size: 26px;
    letter-spacing: 0.12em;
    background: rgba(59, 130, 246, 0.12);
}
.team-card__body {
    padding: 18px 20px 22px;
    display: grid;
    gap: 6px;
    flex: 1;
}
.team-card__name {
    font-size: clamp(16px, 1.8vw, 20px);
    font-weight: 600;
    color: var(--brand-dark);
    margin-bottom: 0;
}
.team-card__meta,
.team-card__meta span {
    font-size: clamp(0.85rem, 1vw, 0.95rem);
    color: var(--text-muted);
}
.team-card__meta span + span::before {
    content: "•";
    margin: 0 6px;
    color: rgba(148, 163, 184, 0.85);
}
.team-card__footer {
    margin-top: 8px;
    font-size: 13px;
    color: rgba(100, 116, 139, 0.9);
}
.empty-state {
    padding: 24px;
    background: rgba(59, 130, 246, 0.08);
    border: 1px dashed rgba(59, 130, 246, 0.36);
    border-radius: 20px;
    color: var(--brand-primary);
    font-weight: 500;
}
.about-cta {
    background: var(--surface-foreground);
    border-radius: 26px;
    padding: clamp(24px, 5vw, 34px);
    box-shadow: 0 26px 48px rgba(15, 23, 42, 0.12);
    border: 1px solid rgba(148, 163, 184, 0.16);
    display: grid;
    gap: 16px;
    text-align: center;
    margin-top: 2.5rem;
    margin-bottom: 4rem;
}
.about-cta h3 {
    font-size: clamp(20px, 2.5vw, 30px);
    font-weight: 700;
    color: var(--brand-dark);
    margin-bottom: 0;
}
.about-cta p {
    margin-bottom: 0;
    color: var(--text-muted);
    font-size: clamp(1rem, 1.1vw, 1.15rem);
    line-height: 1.7;
}
.about-cta .btn {
    justify-self: center;
    padding: 10px 28px;
    border-radius: 999px;
    font-weight: 600;
    box-shadow: 0 18px 32px rgba(37, 99, 235, 0.25);
}
@media (max-width: 992px) {
    .about-hero--split {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    .about-hero__visual {
        min-height: 300px;
    }
    .about-hero__visual::after {
        background: linear-gradient(180deg, rgba(11, 17, 30, 0.15) 0%, rgba(11, 17, 30, 0.85) 100%);
    }
    .about-hero__content {
        padding: clamp(32px, 5vw, 48px);
    }
    .about-hero__cta {
        justify-content: flex-start;
    }
    .division-group__header {
        flex-direction: column;
        align-items: flex-start;
    }
    .metric-card {
        padding: clamp(20px, 3vw, 28px);
    }
}
@media (max-width: 768px) {
    .about-hero__content {
        padding: clamp(28px, 4vw, 40px) !important;
    }
    .about-hero__title {
        font-size: clamp(24px, 6vw, 32px) !important;
    }
    .about-hero__lead {
        font-size: clamp(0.95rem, 1.1vw, 1.1rem) !important;
    }
    .metric-card {
        padding: clamp(18px, 3vw, 24px) !important;
    }
    .story-card,
    .values-card {
        padding: clamp(20px, 3vw, 28px) !important;
    }
}

@media (max-width: 576px) {
    .page-about > .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .about-hero {
        border-radius: 24px;
        margin-bottom: 2rem;
    }
    .about-hero__visual {
        min-height: 240px;
    }
    .about-hero__content {
        padding: 28px 20px 36px !important;
        gap: 1.1rem;
    }
    .about-hero__brand img,
    .about-hero__brand .about-hero__brand-initials {
        width: 48px !important;
        height: 48px !important;
    }
    .about-hero__brand span {
        font-size: 0.9rem !important;
    }
    .about-hero__title {
        font-size: 22px !important;
        line-height: 1.3;
    }
    .about-hero__lead {
        font-size: 0.95rem !important;
        line-height: 1.65;
    }
    .metric-card {
        padding: 18px !important;
    }
    .metric-card__value {
        font-size: 28px !important;
    }
    .timeline__item {
        padding-left: 56px;
    }
    .timeline__item::before {
        left: 14px;
        width: 28px;
        height: 28px;
    }
    .about-hero__cta {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
    }
    .btn-pill {
        width: 100%;
        justify-content: center;
        padding: 0.6rem 1.4rem;
        font-size: 0.95rem;
    }
    .team-card__body {
        padding: 16px 18px 20px;
    }
    .about-cta {
        padding: 24px 20px !important;
        margin-top: 2rem;
        margin-bottom: 3rem;
    }
    .about-cta h3 {
        font-size: 20px !important;
    }
}

/* ============================================
   ANIMASI SMOOTH UNTUK HALAMAN ABOUT
   ============================================ */

@keyframes aboutHeroFadeIn {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes aboutHeroSlideIn {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes aboutCardFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-8px);
    }
}

@keyframes aboutImageZoom {
    from {
        opacity: 0;
        transform: scale(1.1);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes aboutMetricPulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

@keyframes aboutTimelineDraw {
    from {
        height: 0;
        opacity: 0;
    }
    to {
        height: 100%;
        opacity: 1;
    }
}

@keyframes aboutTeamCardSlide {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* About Hero Animations */
.about-hero {
    animation: aboutHeroFadeIn 0.8s ease-out;
}

.about-hero__visual {
    animation: aboutImageZoom 1s ease-out 0.3s both;
}

.about-hero__visual img {
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1), filter 0.6s ease;
}

.about-hero:hover .about-hero__visual img {
    transform: scale(1.05);
    filter: brightness(1.1);
}

.about-hero__content {
    animation: aboutHeroSlideIn 0.8s ease-out 0.2s both;
}

.about-hero__brand {
    animation: fadeInDown 0.6s ease-out 0.4s both;
}

.about-hero__eyebrow {
    animation: fadeInLeft 0.6s ease-out 0.5s both;
}

.about-hero__title {
    animation: fadeInUp 0.8s ease-out 0.6s both;
}

.about-hero__lead {
    animation: fadeInUp 0.8s ease-out 0.7s both;
}

.about-hero__chips {
    animation: fadeInUp 0.6s ease-out 0.8s both;
}

.about-hero__chip {
    transition: transform 0.3s ease, background 0.3s ease;
    animation: scaleIn 0.4s ease-out both;
}

.about-hero__chip:nth-child(1) { animation-delay: 0.9s; }
.about-hero__chip:nth-child(2) { animation-delay: 1s; }
.about-hero__chip:nth-child(3) { animation-delay: 1.1s; }

.about-hero__chip:hover {
    transform: translateY(-2px) scale(1.05);
}

.about-hero__cta {
    animation: fadeInUp 0.6s ease-out 1s both;
}

/* Metric Cards Animations */
.metric-card {
    animation: aboutCardFloat 3s ease-in-out infinite;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.metric-card:nth-child(1) {
    animation-delay: 0s;
}

.metric-card:nth-child(2) {
    animation-delay: 0.5s;
}

.metric-card:nth-child(3) {
    animation-delay: 1s;
}

.metric-card:hover {
    animation-play-state: paused;
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 28px 48px rgba(15, 23, 42, 0.18);
}

.metric-card__value {
    animation: aboutMetricPulse 2s ease-in-out infinite;
    transition: transform 0.3s ease, color 0.3s ease;
}

.metric-card:hover .metric-card__value {
    transform: scale(1.1);
    color: var(--brand-secondary);
}

/* Story & Values Cards */
.story-card,
.values-card {
    animation: fadeInUp 0.6s ease-out both;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.story-card {
    animation-delay: 0.2s;
}

.values-card {
    animation-delay: 0.3s;
}

.story-card:hover,
.values-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 32px 56px rgba(15, 23, 42, 0.16);
}

.values-list li {
    animation: fadeInLeft 0.5s ease-out both;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.values-list li:nth-child(1) { animation-delay: 0.1s; }
.values-list li:nth-child(2) { animation-delay: 0.2s; }
.values-list li:nth-child(3) { animation-delay: 0.3s; }

.values-list li:hover {
    transform: translateX(8px);
    border-color: var(--brand-secondary);
}

/* Timeline Animations */
.timeline {
    position: relative;
}

.timeline::before {
    animation: aboutTimelineDraw 1s ease-out 0.5s both;
}

.timeline__item {
    animation: aboutTeamCardSlide 0.6s ease-out both;
    transition: transform 0.3s ease;
}

.timeline__item:nth-child(1) { animation-delay: 0.6s; }
.timeline__item:nth-child(2) { animation-delay: 0.7s; }
.timeline__item:nth-child(3) { animation-delay: 0.8s; }
.timeline__item:nth-child(4) { animation-delay: 0.9s; }

.timeline__item:hover {
    transform: translateX(8px);
}

.timeline__item::before {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.timeline__item:hover::before {
    transform: scale(1.2);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
}

/* Team Cards Animations */
.team-card {
    animation: aboutTeamCardSlide 0.5s ease-out both;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
}

.team-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 28px 52px rgba(15, 23, 42, 0.2);
}

.team-card__media {
    overflow: hidden;
    border-radius: 16px;
}

.team-card__media img,
.team-card__placeholder {
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.5s ease;
}

.team-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
}

.team-card:hover .team-card__media img,
.team-card:hover .team-card__placeholder {
    transform: scale(1.05);
    filter: brightness(1.05);
}

.team-card__name {
    transition: color 0.3s ease;
}

.team-card:hover .team-card__name {
    color: var(--brand-primary);
}

/* Division Group Animations */
.division-group {
    animation: fadeInUp 0.6s ease-out both;
}

.division-group:nth-child(1) { animation-delay: 0.1s; }
.division-group:nth-child(2) { animation-delay: 0.2s; }
.division-group:nth-child(3) { animation-delay: 0.3s; }
.division-group:nth-child(4) { animation-delay: 0.4s; }
.division-group:nth-child(5) { animation-delay: 0.5s; }

.division-group__header {
    animation: fadeInLeft 0.5s ease-out;
}

/* About CTA Animations */
.about-cta {
    animation: fadeInUp 0.8s ease-out;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-cta:hover {
    transform: translateY(-4px);
    box-shadow: 0 32px 64px rgba(15, 23, 42, 0.18);
}

.btn-pill {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-pill::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
}

.btn-pill:hover::before {
    width: 300px;
    height: 300px;
}

.btn-pill:hover {
    transform: translateY(-2px) scale(1.02);
}

.btn-pill:active {
    transform: translateY(0) scale(0.98);
}

/* Stagger Animation untuk Grid Items */
.team-card {
    opacity: 0;
    animation: aboutTeamCardSlide 0.5s ease-out forwards;
}

/* Reduce Motion */
@media (prefers-reduced-motion: reduce) {
    .about-hero,
    .metric-card,
    .team-card,
    .timeline__item,
    .story-card,
    .values-card {
        animation: none !important;
    }
    
    .metric-card {
        animation: none !important;
    }
}
</style>
<div class="page-about">
    <div class="container py-4">
        <section class="about-hero about-hero--split">
            <div class="about-hero__visual">
                <?php if ($bannerAsset['exists']): ?>
                    <img src="<?= esc($bannerAsset['url']) ?>" alt="Banner <?= esc($companyName) ?>">
                <?php else: ?>
                    <div class="about-hero__visual-fallback"></div>
                <?php endif; ?>
            </div>
            <div class="about-hero__content">
                <div class="about-hero__brand">
                    <?php if ($logoAsset['exists']): ?>
                        <img src="<?= esc($logoAsset['url']) ?>" alt="Logo <?= esc($companyName) ?>">
                    <?php else: ?>
                        <div class="about-hero__brand-initials"><?= esc($companyInitials) ?></div>
                    <?php endif; ?>
                    <span><?= esc($companyName) ?></span>
                </div>
                <span class="about-hero__eyebrow">Sekilas Tentang Kami</span>
                <h1 class="about-hero__title">Menjadi rumah inovasi digital yang mendampingi pertumbuhan mitra dan komunitas.</h1>
                <p class="about-hero__lead">Kami menghadirkan ekosistem layanan yang saling terhubung—mulai dari strategi, desain pengalaman, hingga implementasi teknologi—agar setiap ide dapat diwujudkan secara berkelanjutan.</p>
                <p class="about-hero__lead">Dengan tim multidisiplin yang agile, kami membantu klien merancang produk yang relevan, menjaga kualitas delivery, sekaligus menguatkan kolaborasi lintas fungsi.</p>
                <div class="about-hero__chips">
                    <span class="about-hero__chip">Skala Nasional</span>
                    <span class="about-hero__chip">Produk &amp; Inovasi</span>
                    <span class="about-hero__chip">Kemitraan Strategis</span>
                </div>
                <div class="about-hero__cta">
                    <a class="btn-pill btn-pill--primary" href="<?= base_url('contact') ?>">Selengkapnya</a>
                    <a class="btn-pill btn-pill--ghost" href="#struktur">Lihat struktur tim</a>
                </div>
            </div>
        </section>

        <section class="about-story row g-3 g-lg-4 align-items-stretch">
            <div class="col-12 col-lg-7">
                <article class="story-card">
                    <h2>Misi Kami</h2>
                    <p>Kami percaya setiap interaksi digital harus terasa manusiawi. Itu sebabnya kami merancang kerangka kerja terintegrasi mulai dari riset, desain pengalaman, produksi konten, hingga implementasi teknologi. Dengan proses yang adaptif, kami membantu klien memetakan peluang baru dan menghadirkan produk yang benar-benar digunakan.</p>
                </article>
            </div>
            <div class="col-12 col-lg-5">
                <aside class="values-card">
                    <h3>Nilai Inti Tim</h3>
                    <ul class="values-list">
                        <?php foreach ($coreValues as $value): ?>
                            <li>
                                <strong><?= esc($value['title']) ?></strong>
                                <span><?= esc($value['desc']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>
            </div>
        </section>


        <section id="struktur" class="about-structure">
            <div class="section-heading">
                <span class="section-heading__label">
                    <span class="tag-chip tag-chip--success">Struktur</span>
                </span>
                <h3 class="section-heading__title">Tim dan Penempatan Divisi</h3>
                <p class="section-heading__lead">Setiap divisi bergerak dengan peran jelas namun tetap terhubung melalui ritual komunikasi mingguan agar prioritas strategis selaras.</p>
            </div>

            <?php if (empty($pegawai)): ?>
                <div class="empty-state">Belum ada data pegawai yang dapat ditampilkan. Silakan lengkapi melalui dashboard admin.</div>
            <?php else: ?>
                <?php foreach ($divisiList as $divisi): ?>
                    <?php $items = $groupedPegawai[$divisi] ?? []; ?>
                    <div class="division-group">
                        <div class="division-group__header">
                            <h4 class="division-group__title"><?= esc($divisiLabels[$divisi] ?? $divisi) ?></h4>
                            <p class="division-group__info"><?= esc(count($items)) ?> anggota aktif</p>
                        </div>

                        <?php if (empty($items)): ?>
                            <div class="empty-state">Data divisi <?= esc($divisi) ?> belum tersedia.</div>
                        <?php else: ?>
                            <div class="row g-4 g-lg-5">
                                <?php foreach ($items as $pegawaiItem): ?>
                                    <?php
                                        $foto    = $resolvePhoto($pegawaiItem['foto_pegawai'] ?? '');
                                        $initial = $makeInitials($pegawaiItem['nama_pegawai'] ?? '', 2);
                                        $gender  = $pegawaiItem['jenis_kelamin'] ?? '';
                                        $birth   = $pegawaiItem['tanggal_lahir'] ?? '';
                                        $genderLabel = $gender !== '' ? ucwords(strtolower($gender)) : 'Belum diisi';
                                        if ($birth !== '') {
                                            $birthLabel = date('d M Y', strtotime($birth));
                                        } else {
                                            $birthLabel = 'Belum diisi';
                                        }
                                    ?>
                                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-3 mb-lg-4">
                                        <article class="team-card">
                                            <div class="team-card__media">
                                                <?php if ($foto['exists']): ?>
                                                    <img src="<?= esc($foto['url']) ?>" alt="Foto <?= esc($pegawaiItem['nama_pegawai']) ?>">
                                                <?php else: ?>
                                                    <div class="team-card__placeholder"><?= esc($initial) ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="team-card__body">
                                                <h5 class="team-card__name"><?= esc($pegawaiItem['nama_pegawai']) ?></h5>
                                                <div class="team-card__meta">
                                                    <span><?= esc($genderLabel) ?></span>
                                                </div>
                                                <div class="team-card__footer">Tanggal lahir: <?= esc($birthLabel) ?></div>
                                            </div>
                                        </article>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="about-cta">
            <h3>Ingin membangun pengalaman digital berikutnya?</h3>
            <p>Jadwalkan sesi diskusi dengan kami. Tim akan membantu memetakan kebutuhan dan merancang langkah yang paling relevan.</p>
            <a class="btn btn-primary px-4" href="<?= base_url('contact') ?>">Hubungi Kami</a>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
