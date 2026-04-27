<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Custom Styles untuk Profil -->
<style>
    .hero-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 3rem;
        color: white;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .hero-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .profile-card .card-header {
        border-radius: 12px 12px 0 0;
        border: none;
        padding: 1.25rem;
    }

    .profile-field {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .profile-field:last-child {
        border-bottom: none;
    }

    .profile-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-value {
        font-size: 1.1rem;
        font-weight: 500;
        color: #212529;
    }

    .ipk-display {
        position: relative;
        padding: 2rem 0;
    }

    .ipk-number {
        font-size: 4rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .ipk-label {
        font-size: 1rem;
        color: #6c757d;
        margin-top: 1rem;
    }

    .ipk-badge {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        margin-top: 1rem;
    }

    .matkul-section {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .matkul-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        padding: 1rem 0;
    }

    .matkul-item {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .matkul-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .matkul-number {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .matkul-name {
        color: #212529;
        font-weight: 500;
        font-size: 0.95rem;
    }

    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 2rem;
        color: #212529;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title i {
        color: #667eea;
    }
</style>

<!-- Hero Header -->
<div class="hero-header">
    <h1>
        <i class="bi bi-person-circle"></i> Profil Akademik
    </h1>
    <p class="mb-0 fs-6">Selamat datang di halaman profil akademik Anda</p>
</div>

<!-- Profile Cards Row -->
<div class="row g-4 mb-5">
    <!-- Data Pribadi Card -->
    <div class="col-lg-6">
        <div class="card profile-card">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0"><i class="bi bi-person-fill"></i> Data Pribadi</h5>
            </div>
            <div class="card-body p-0">
                <div class="p-3 text-center">
                    <img src="<?= esc(avatar_url($profile['nama_lengkap'])) ?>" alt="<?= esc($profile['nama_lengkap']) ?>" class="rounded-circle mb-3" width="120" height="120">
                    <div class="h5 mb-1"><?= esc($profile['nama_lengkap']) ?></div>
                    <div class="text-muted mb-4">Inisial: <?= esc(inisial_nama($profile['nama_lengkap'])) ?></div>
                </div>
                <div class="p-3">
                    <div class="profile-field">
                        <span class="profile-label">NPM</span>
                        <span class="profile-value"><?= esc($profile['npm']) ?></span>
                    </div>
                    <div class="profile-field">
                        <span class="profile-label">Nama Lengkap</span>
                        <span class="profile-value"><?= esc($profile['nama_lengkap']) ?></span>
                    </div>
                    <div class="profile-field">
                        <span class="profile-label">Program Studi</span>
                        <span class="profile-value"><?= esc($profile['program_studi']) ?></span>
                    </div>
                    <div class="profile-field" style="border-bottom: none;">
                        <span class="profile-label">Angkatan</span>
                        <span class="profile-value"><?= esc($profile['angkatan']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- IPK Card -->
    <div class="col-lg-6">
        <div class="card profile-card">
            <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Indeks Prestasi Kumulatif</h5>
            </div>
            <div class="card-body text-center pt-4 pb-4">
                <p class="text-muted mb-3 fw-5">IPK Anda saat ini</p>
                <div class="ipk-display">
                    <div class="ipk-number"><?= esc($profile['ipk']) ?></div>
                    <?php 
                        $ipk = $profile['ipk'];
                        if ($ipk >= 3.5) {
                            $badge_class = 'bg-success';
                            $status = 'Sangat Memuaskan';
                        } elseif ($ipk >= 3.0) {
                            $badge_class = 'bg-warning';
                            $status = 'Memuaskan';
                        } else {
                            $badge_class = 'bg-danger';
                            $status = 'Cukup';
                        }
                    ?>
                    <span class="ipk-badge <?= $badge_class ?> text-white">
                        <?= esc($status) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Mata Kuliah Section -->
<div class="matkul-section">
    <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 12px 12px 0 0; border: none; padding: 1.5rem;">
        <h5 class="mb-0"><i class="bi bi-book-fill"></i> Daftar Mata Kuliah yang Diambil</h5>
    </div>

    <div class="card-body p-4">
        <div class="matkul-grid">
            <?php foreach ($matkul as $index => $mata_kuliah): ?>
                <div class="matkul-item">
                    <div class="matkul-number"><?= $index + 1 ?></div>
                    <div class="matkul-name"><?= esc($mata_kuliah) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card-footer" style="background-color: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px;">
        <small class="text-muted">
            <i class="bi bi-check-circle"></i> Total: <?= esc(count($matkul)) ?> mata kuliah sedang diambil
        </small>
    </div>
</div>

<?= $this->endSection() ?>
