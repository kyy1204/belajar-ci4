<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0"><i class="bi bi-people"></i> Manajemen Pengguna</h2>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $index => $user): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc((string)$user['nama_lengkap']) ?></td>
                                <td><?= esc((string)$user['username']) ?></td>
                                <td><?= esc((string)$user['email']) ?></td>
                                <td>
                                    <?php
                                    $roleBadge = match ($user['role']) {
                                        'admin' => 'bg-danger',
                                        'petugas' => 'bg-warning text-dark',
                                        'anggota' => 'bg-info text-dark',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $roleBadge ?>"><?= ucfirst(esc((string)$user['role'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($user['aktif']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- Form Ubah Role -->
                                        <form action="<?= base_url('admin/pengguna/ubah-role/' . $user['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <div class="input-group input-group-sm">
                                                <select name="role" class="form-select" <?= $user['id'] == session()->get('user_id') ? 'disabled' : '' ?>>
                                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                    <option value="petugas" <?= $user['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                                    <option value="anggota" <?= $user['role'] == 'anggota' ? 'selected' : '' ?>>Anggota</option>
                                                </select>
                                                <button type="submit" class="btn btn-outline-primary" <?= $user['id'] == session()->get('user_id') ? 'disabled' : '' ?> title="Ubah Role">
                                                    <i class="bi bi-save"></i>
                                                </button>
                                            </div>
                                        </form>

                                        <!-- Form Toggle Status -->
                                        <form action="<?= base_url('admin/pengguna/toggle-status/' . $user['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <?php if ($user['aktif']): ?>
                                                <button type="submit" class="btn btn-sm btn-warning" <?= $user['id'] == session()->get('user_id') ? 'disabled' : '' ?> title="Nonaktifkan" onclick="return confirm('Yakin ingin menonaktifkan pengguna ini?')">
                                                    <i class="bi bi-person-x"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-sm btn-success" <?= $user['id'] == session()->get('user_id') ? 'disabled' : '' ?> title="Aktifkan" onclick="return confirm('Yakin ingin mengaktifkan pengguna ini?')">
                                                    <i class="bi bi-person-check"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
