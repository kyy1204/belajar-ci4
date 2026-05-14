<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-bar-chart-fill'></i> Statistik Buku</h2>
        <p class='text-muted mb-0'>Ringkasan data dan inventaris buku</p>
    </div>
    <a href='<?= base_url('buku') ?>' class='btn btn-secondary'>
        <i class='bi bi-arrow-left'></i> Kembali ke Daftar Buku
    </a>
</div>

<!-- Widget Ringkasan -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white mb-3 h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5 class="card-title"><i class="bi bi-book"></i> Total Buku</h5>
                <h2 class="display-5 mb-0"><?= $totalBuku ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white mb-3 h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5 class="card-title"><i class="bi bi-boxes"></i> Total Stok Keseluruhan</h5>
                <h2 class="display-5 mb-0"><?= $totalStok ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white mb-3 h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5 class="card-title"><i class="bi bi-calculator"></i> Rata-rata Stok per Buku</h5>
                <h2 class="display-5 mb-0"><?= number_format($rataStok, 1) ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Distribusi per Kategori -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Distribusi per Kategori</h5>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th class="text-center">Jumlah Buku</th>
                            <th class="text-center">Total Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($distribusiKategori)): ?>
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                        <?php else: ?>
                            <?php foreach($distribusiKategori as $dk): ?>
                                <tr>
                                    <td><?= esc($dk['nama_kategori'] ?? 'Tanpa Kategori') ?></td>
                                    <td class="text-center"><?= $dk['jumlah_buku'] ?></td>
                                    <td class="text-center"><?= $dk['total_stok'] ?? 0 ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Top 5 Stok Terbanyak -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-sort-up"></i> 5 Buku dengan Stok Terbanyak</h5>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($topStok)): ?>
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                        <?php else: ?>
                            <?php foreach($topStok as $ts): ?>
                                <tr>
                                    <td><?= esc($ts['judul']) ?></td>
                                    <td>
                                        <?php if($ts['nama_kategori']): ?>
                                            <span class="badge bg-secondary"><?= esc($ts['nama_kategori']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><span class="badge bg-success"><?= $ts['stok'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Buku Perlu Restock -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-danger"><i class="bi bi-exclamation-triangle"></i> Buku Perlu Restock (Stok 0)</h5>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($stokHabis)): ?>
                            <tr><td colspan="3" class="text-center text-muted">Semua buku memiliki stok</td></tr>
                        <?php else: ?>
                            <?php foreach($stokHabis as $sh): ?>
                                <tr>
                                    <td><?= esc($sh['judul']) ?></td>
                                    <td><?= esc($sh['penulis']) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('buku/edit/'.$sh['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit/Restock"><i class="bi bi-pencil"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
