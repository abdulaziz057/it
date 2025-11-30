<aside class="sidebar-stack">
    <?= view_cell('\App\Libraries\Widget::recentPost', ['limit' => 6]) ?>

    <div class="sidebar-card">
        <div class="sidebar-card__title">Kategori Populer</div>
        <div class="d-flex flex-wrap gap-2">
            <span class="tag-chip tag-chip--primary">Transformasi Digital</span>
            <span class="tag-chip tag-chip--success">Product Launch</span>
            <span class="tag-chip tag-chip--primary">UX Research</span>
            <span class="tag-chip tag-chip--success">Performa</span>
            <span class="tag-chip tag-chip--primary">Kolaborasi</span>
        </div>
    </div>

    <div class="sidebar-card">
        <div class="sidebar-card__title">Newsletter</div>
        <p class="mb-3 text-muted">Dapatkan kabar terbaru seputar proyek, insight, dan event kami langsung ke email kamu.</p>
        <form class="d-grid gap-2">
            <div class="input-pill">
                <span class="icon">📬</span>
                <input type="email" placeholder="Email kamu" required>
            </div>
            <button type="submit" class="btn btn-primary btn-filter">Langganan Sekarang</button>
        </form>
    </div>
</aside>