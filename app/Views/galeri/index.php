<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Custom Styles untuk Galeri -->
<style>
    .gallery-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 3rem;
        color: white;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        text-align: center;
    }

    .gallery-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .gallery-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        height: 100%;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .gallery-card img {
        transition: transform 0.3s ease;
    }

    .gallery-card:hover img {
        transform: scale(1.05);
    }

    .gallery-card .card-body {
        padding: 1.5rem;
    }

    .filter-buttons .btn {
        margin: 0.25rem;
        border-radius: 20px;
        font-weight: 500;
    }

    .filter-buttons .btn.active {
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }

    .category-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0, 123, 255, 0.9);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }
</style>

<div class="container my-4">
    <!-- Header Galeri -->
    <div class="gallery-header">
        <h1><i class="bi bi-images"></i> Galeri Gambar</h1>
        <p class="mb-0">Koleksi gambar indah dari berbagai kategori</p>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Filter Kategori -->
            <div class="mb-4">
                <h5 class="text-muted mb-3"><i class="bi bi-funnel"></i> Filter Kategori:</h5>
                <div class="filter-buttons">
                    <a href="<?= base_url('galeri') ?>" class="btn btn-outline-primary <?= !$kategori_aktif ? 'active' : '' ?>">
                        <i class="bi bi-grid"></i> Semua
                    </a>
                    <?php foreach ($kategori_list as $kat): ?>
                        <a href="<?= base_url('galeri?kategori=' . $kat) ?>" class="btn btn-outline-secondary <?= $kategori_aktif === $kat ? 'active' : '' ?>">
                            <i class="bi bi-tag"></i> <?= ucfirst($kat) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Grid Gambar -->
            <div class="row">
                <?php if (empty($galeri)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center" role="alert">
                            <i class="bi bi-info-circle"></i> Tidak ada gambar dalam kategori ini.
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($galeri as $item): ?>
                        <div class="col-md-4 mb-4">
                            <div class="gallery-card position-relative">
                                <div class="category-badge">
                                    <?= ucfirst($item['kategori']) ?>
                                </div>
                                <img src="<?= esc($item['url_gambar']) ?>" class="card-img-top" alt="<?= esc($item['judul']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-primary"><?= esc($item['judul']) ?></h5>
                                    <p class="card-text text-muted flex-grow-1">
                                        <?= truncate_text(esc($item['deskripsi']), 100) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>