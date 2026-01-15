<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-history text-success"></i> Riwayat Laporan</h4>
            <p class="text-muted mb-0">Semua laporan yang pernah Anda kirim</p>
        </div>
        <a href="/laporan" class="btn btn-success">
            <i class="fa fa-plus"></i> Lapor Sampah Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #9E9E9E 0%, #757575 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Total Laporan</h6>
                            <h2 class="mb-0 fw-bold"><?= $stats['total'] ?></h2>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Laporan Baru</h6>
                            <h2 class="mb-0 fw-bold"><?= $stats['baru'] ?></h2>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Diproses</h6>
                            <h2 class="mb-0 fw-bold"><?= $stats['diproses'] ?></h2>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-spinner"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Selesai</h6>
                            <h2 class="mb-0 fw-bold"><?= $stats['selesai'] ?></h2>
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
            <h5 class="mb-0"><i class="fa fa-list"></i> Semua Laporan Saya</h5>
        </div>
        <div class="card-body">
            <?php if (empty($laporan)): ?>
                <div class="text-center py-5">
                    <i class="fa fa-inbox fa-5x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada riwayat laporan</h5>
                    <p class="text-muted">Mulai laporkan sampah di sekitar Anda</p>
                    <a href="<?= site_url('laporan') ?>" class="btn btn-success">
                        <i class="fa fa-plus"></i> Buat Laporan Baru
                    </a>
                </div>
            <?php else: ?>
                <table id="tableRiwayat" class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Foto</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($laporan as $l): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <small><?= date('d/m/Y', strtotime($l['created_at'])) ?></small><br>
                                    <small class="text-muted"><?= date('H:i', strtotime($l['created_at'])) ?> WITA</small>
                                </td>
                                <td>
                                    <?php if (!empty($l['foto'])): ?>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ($l['foto'] as $f): ?>
                                                <img src="<?= base_url('uploads/laporan/' . $f['foto']) ?>"
                                                    width="50" height="40"
                                                    style="object-fit:cover; cursor:pointer;"
                                                    class="rounded img-thumbnail"
                                                    onclick="previewFoto('<?= base_url('uploads/laporan/' . $f['foto']) ?>')">
                                            <?php endforeach ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= esc($l['kategori']) ?></span></td>
                                <td>
                                    <small><?= esc($l['alamat']) ?></small>
                                    <?php if ($l['latitude']): ?>
                                        <br>
                                        <a href="https://maps.google.com/?q=<?= $l['latitude'] ?>,<?= $l['longitude'] ?>"
                                            target="_blank"
                                            class="text-decoration-none">
                                            <i class="fa fa-map-marker-alt text-danger"></i> Lokasi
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
                                <td>
                                    <?php if ($l['status'] == 0): ?>
                                        <span class="badge bg-primary">Baru</span>
                                    <?php elseif ($l['status'] == 1): ?>
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif ?>
                                </td>
                                <td style="white-space: nowrap;">
                                    <button class="btn btn-info btn-sm"
                                        onclick="window.location.href='<?= site_url('laporan/detail/' . $l['id_laporan']) ?>'"
                                        title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </button>

                                    <?php if ($l['status'] == 0): ?>
                                        <button class="btn btn-danger btn-sm btn-hapus"
                                            data-id="<?= $l['id_laporan'] ?>"
                                            title="Hapus Laporan">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif ?>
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
        // DataTable
        $('#tableRiwayat').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [10, 25, 50, 100],
            order: [
                [1, 'desc']
            ], // Sort by tanggal descending
            columnDefs: [{
                    orderable: false,
                    targets: [2, 7]
                } // Foto & aksi tidak bisa di-sort
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ laporan",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ laporan",
                zeroRecords: "Laporan tidak ditemukan",
                emptyTable: "Belum ada riwayat laporan",
                paginate: {
                    next: "›",
                    previous: "‹"
                }
            }
        });

        // 🔥 HAPUS LAPORAN
        $(document).on('click', '.btn-hapus', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: 'Yakin hapus laporan?',
                text: 'Data akan dihapus permanen termasuk foto!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= site_url('laporan/delete/') ?>' + id;
                }
            });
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

<?= $this->endSection() ?>