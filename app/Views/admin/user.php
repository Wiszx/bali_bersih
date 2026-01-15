<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-users text-primary"></i> Kelola User</h4>
            <p class="text-muted mb-0">Daftar semua pengguna aplikasi Bali Bersih</p>
        </div>
        <!-- <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Dashboard
        </a> -->
    </div>

    <!-- Stats Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Total User Terdaftar</h6>
                            <h2 class="mb-0 fw-bold"><?= count($users) ?></h2>
                            <small style="color: rgba(255,255,255,0.8);">Pengguna aktif aplikasi</small>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fa fa-list"></i> Daftar User</h5>
        </div>
        <div class="card-body">
            <table id="tableUser" class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Alamat Utama</th>
                        <th>Jumlah Alamat</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fa fa-users fa-3x mb-3 d-block text-muted"></i>
                                Belum ada user terdaftar
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($users as $u): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= esc($u['username']) ?></strong><br>
                                    <span class="badge bg-info">User</span>
                                </td>
                                <td><?= esc($u['nama']) ?></td>
                                <td>
                                    <small><i class="fa fa-envelope text-muted"></i> <?= esc($u['email']) ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($u['telp'])): ?>
                                        <i class="fa fa-phone text-success"></i> <?= esc($u['telp']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if ($u['alamat_utama'] != '-'): ?>
                                        <small><?= esc($u['alamat_utama']) ?></small><br>
                                        <?php if ($u['latitude']): ?>
                                            <a href="https://maps.google.com/?q=<?= $u['latitude'] ?>,<?= $u['longitude'] ?>"
                                                target="_blank" class="text-decoration-none">
                                                <i class="fa fa-map-marker-alt text-danger"></i> Lokasi
                                            </a>
                                        <?php endif ?>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada alamat</span>
                                    <?php endif ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= $u['jml_alamat'] ?> Alamat</span>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></small>
                                </td>
                                <td>
                                    <button class="btn btn-info btn-sm"
                                        onclick="window.location.href='<?= site_url('admin/user/detail/' . $u['id_user']) ?>'"
                                        title="Lihat Detail">
                                        <i class="fa fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableUser').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [10, 25, 50, 100],
            order: [
                [6, 'desc']
            ], // Sort by terdaftar
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ user",
                zeroRecords: "User tidak ditemukan",
                emptyTable: "Belum ada user terdaftar",
                paginate: {
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });
</script>

<?php if (session('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session('success') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
        });
    </script>
<?php endif ?>

<?php if (session('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= session('error') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
        });
    </script>
<?php endif ?>

<?= $this->endSection() ?>