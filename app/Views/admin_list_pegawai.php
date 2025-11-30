<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>
<?php
    $this->setVar('pageTitle', 'Manajemen Perusahaan');
?>

<?php if ($message = session()->getFlashdata('message')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <strong>Berhasil!</strong> <?= esc($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="admin-card mb-4">
    <div class="admin-card__header">
        <div>
            <h2 class="admin-card__title mb-1">Daftar Pegawai</h2>
            <p class="text-muted mb-0 small">Kelola data pegawai beserta foto profilnya.</p>
        </div>
        <a class="btn btn-admin btn-admin-primary" href="<?= base_url('admin/perusahaan/new') ?>">
            <span>➕</span>
            <span>Tambah Pegawai</span>
        </a>
    </div>

    <div class="admin-card__body">
        <?php
            $divisiLabels = [
                'Direktur Utama' => 'Direktur Utama',
                'IT' => 'IT (Information Technology)',
                'Produksi' => 'Produksi',
                'Marketing' => 'Marketing',
                'HR' => 'HR (Human Resource)',
            ];
        ?>

        <?php if (empty($pegawai)): ?>
            <div class="admin-empty">
                <div class="admin-empty__icon">👥</div>
                <div class="admin-empty__title">Belum ada data pegawai</div>
                <div class="admin-empty__text">Tambahkan data pegawai pertama Anda untuk memulai.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Nama Pegawai</th>
                            <th>Tanggal Lahir</th>
                            <th>Divisi</th>
                            <th>Jenis Kelamin</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pegawai as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($row['id_pegawai']) ?></td>
                                <td>
                                    <?php if (! empty($row['foto_pegawai'])): ?>
                                        <img
                                            src="<?= base_url($row['foto_pegawai']) ?>"
                                            alt="Foto <?= esc($row['nama_pegawai']) ?>"
                                            class="rounded"
                                            style="width: 56px; height: 56px; object-fit: cover; border: 2px solid var(--admin-border);">
                                    <?php else: ?>
                                        <div class="d-inline-flex align-items-center justify-content-center rounded bg-light text-muted" style="width: 56px; height: 56px; font-size: 20px;">
                                            👤
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark mb-1"><?= esc($row['nama_pegawai']) ?></div>
                                    <div class="text-muted small">
                                        <?php
                                            $createdAt = $row['created_at'] ?? null;
                                            if ($createdAt) {
                                                echo esc(date('d M Y', strtotime($createdAt)));
                                            } else {
                                                echo '-';
                                            }
                                        ?>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                        $tanggalLahir = $row['tanggal_lahir'] ?? null;
                                        if ($tanggalLahir) {
                                            echo esc(date('d M Y', strtotime($tanggalLahir)));
                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td>
                                    <span class="admin-badge admin-badge--primary">
                                        <?= esc($divisiLabels[$row['divisi'] ?? ''] ?? ($row['divisi'] ?? '-')) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                        $gender = strtolower($row['jenis_kelamin'] ?? '');
                                        $badgeClass = $gender === 'laki-laki' ? 'admin-badge--primary' : 'admin-badge--secondary';
                                    ?>
                                    <span class="admin-badge <?= $badgeClass ?> text-uppercase">
                                        <?= esc($row['jenis_kelamin']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="<?= base_url('admin/perusahaan/'.$row['id_pegawai'].'/edit') ?>" class="btn btn-sm btn-admin btn-admin-outline">
                                            ✏️ Edit
                                        </a>
                                        <form action="<?= base_url('admin/perusahaan/'.$row['id_pegawai'].'/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data pegawai ini secara permanen?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-admin btn-admin-danger">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
