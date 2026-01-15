<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-history text-success"></i> Riwayat Laporan</h4>
            <p class="text-muted mb-0">Semua laporan yang telah diselesaikan</p>
        </div>
        <!-- <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Dashboard
        </a> -->
    </div>

    <!-- Stats Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Total Laporan Selesai</h6>
                            <h2 class="mb-0 fw-bold"><?= count($laporanSelesai) ?></h2>
                            <small style="color: rgba(255,255,255,0.8);">Laporan yang telah ditangani hingga selesai</small>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fa fa-check-circle"></i> Laporan Selesai</h5>
        </div>
        <div class="card-body">
            <table id="tableRiwayat" class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Waktu Selesai</th>
                        <th>Pelapor</th>
                        <th>Foto</th>
                        <th>Kategori</th>
                        <th>Alamat & Lokasi</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporanSelesai)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fa fa-inbox fa-3x mb-3 d-block text-muted"></i>
                                Belum ada laporan yang diselesaikan
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($laporanSelesai as $l): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <small class="text-muted">Dibuat:</small><br>
                                    <strong><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></strong><br>
                                    <small class="text-success">Selesai:</small><br>
                                    <strong class="text-success"><?= date('d/m/Y H:i', strtotime($l['updated_at'])) ?></strong>
                                </td>
                                <td>
                                    <strong><?= esc($l['nama_user']) ?></strong><br>
                                    <span class="badge bg-success">Selesai</span>
                                </td>
                                <td>
                                    <?php if (!empty($l['foto'])): ?>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ($l['foto'] as $f): ?>
                                                <img src="<?= base_url('uploads/laporan/' . $f['foto']) ?>"
                                                    width="60" height="50"
                                                    style="object-fit:cover; cursor:pointer;"
                                                    class="rounded img-thumbnail"
                                                    onclick="previewFoto('<?= base_url('uploads/laporan/' . $f['foto']) ?>')">
                                            <?php endforeach ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= esc($l['kategori']) ?></span>
                                </td>
                                <td>
                                    <small><?= esc($l['alamat']) ?></small><br>
                                    <?php if ($l['latitude']): ?>
                                        <a href="https://maps.google.com/?q=<?= $l['latitude'] ?>,<?= $l['longitude'] ?>"
                                            target="_blank" class="text-decoration-none">
                                            <i class="fa fa-map-marker-alt text-danger"></i> Lihat Lokasi
                                        </a>
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if (!empty($l['catatan'])): ?>
                                        <small><?= nl2br(esc($l['catatan'])) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <button class="btn btn-info btn-sm"
                                        onclick="window.location.href='<?= site_url('admin/detailLaporan/' . $l['id_laporan']) ?>'"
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

<!-- Modal Preview Foto -->
<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body text-center p-0">
                <img id="fotoPreview" src="" style="max-width:100%; max-height:80vh;">
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // DataTable dengan export buttons
        $('#tableRiwayat').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [10, 25, 50, 100],
            order: [
                [1, 'desc']
            ], // Sort by waktu selesai descending
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ laporan",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada riwayat laporan",
                paginate: {
                    next: "›",
                    previous: "‹",
                    first: "«",
                    last: "»"
                }
            }
        });
    });

    // Preview foto
    function previewFoto(src) {
        document.getElementById('fotoPreview').src = src;
        new bootstrap.Modal(document.getElementById('fotoModal')).show();
    }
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

<?php if (session('info')): ?>
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Info',
            text: '<?= session('info') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
        });
    </script>
<?php endif ?>

<?= $this->endSection() ?>