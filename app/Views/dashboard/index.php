<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-home text-success"></i> Dashboard</h4>
            <p class="text-muted mb-0">Selamat datang, <?= session('nama') ?>!</p>
        </div>
        <div>
            <a href="/laporan" class="btn btn-success">
                <i class="fa fa-plus"></i> Lapor Sampah
            </a>
            <a href="/laporan/riwayat" class="btn btn-secondary">
                <i class="fa fa-clock"></i> Riwayat
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Laporan Baru</h6>
                            <h2 class="mb-0 fw-bold"><?= count($laporanBaru) ?></h2>
                            <small style="color: rgba(255,255,255,0.8);">Menunggu diproses</small>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Sedang Diproses</h6>
                            <h2 class="mb-0 fw-bold"><?= count($laporanProses) ?></h2>
                            <small style="color: rgba(255,255,255,0.8);">Dalam penanganan</small>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-spinner fa-spin"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1" style="color: rgba(255,255,255,0.9);">Laporan Selesai</h6>
                            <h2 class="mb-0 fw-bold"><?= $countSelesai ?></h2>
                            <small style="color: rgba(255,255,255,0.8);">Total diselesaikan</small>
                        </div>
                        <div class="fs-1" style="opacity: 0.3;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL 1: LAPORAN BARU -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fa fa-bell"></i> Laporan Baru Saya</h5>
        </div>
        <div class="card-body">
            <table id="tableBaru" class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Foto</th>
                        <th>Kategori</th>
                        <th>Alamat & Lokasi</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporanBaru)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada laporan baru</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporanBaru as $l): ?>
                            <tr>
                                <td><?= date('d-m-Y H:i', strtotime($l['created_at'])) ?></td>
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
                                <td><?= esc($l['kategori']) ?></td>
                                <td>
                                    <small><?= esc($l['alamat']) ?></small><br>
                                    <?php if ($l['latitude']): ?>
                                        <a href="https://maps.google.com/?q=<?= $l['latitude'] ?>,<?= $l['longitude'] ?>"
                                            target="_blank" class="text-decoration-none">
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
                                <td style="white-space: nowrap;">
                                    <button class="btn btn-warning btn-sm"
                                        onclick="window.location.href='<?= site_url('laporan/edit/' . $l['id_laporan']) ?>'"
                                        title="Edit Laporan">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm btn-hapus"
                                        data-id="<?= $l['id_laporan'] ?>"
                                        title="Hapus Laporan">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL 2: LAPORAN DIPROSES -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0"><i class="fa fa-spinner"></i> Laporan Sedang Diproses</h5>
        </div>
        <div class="card-body">
            <table id="tableProses" class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Foto</th>
                        <th>Kategori</th>
                        <th>Alamat & Lokasi</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporanProses)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada laporan diproses</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporanProses as $l): ?>
                            <tr>
                                <td><?= date('d-m-Y H:i', strtotime($l['created_at'])) ?></td>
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
                                <td><?= esc($l['kategori']) ?></td>
                                <td>
                                    <small><?= esc($l['alamat']) ?></small><br>
                                    <?php if ($l['latitude']): ?>
                                        <a href="https://maps.google.com/?q=<?= $l['latitude'] ?>,<?= $l['longitude'] ?>"
                                            target="_blank" class="text-decoration-none">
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
                                    <button class="btn btn-info btn-sm"
                                        onclick="window.location.href='<?= site_url('laporan/detail/' . $l['id_laporan']) ?>'"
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
        // Cek apakah tabel ada dan ada baris data
        if ($('#tableBaru tbody tr').length > 0 && !$('#tableBaru tbody tr td[colspan]').length) {
            $('#tableBaru').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                lengthMenu: [5, 10, 25, 50],
                destroy: true, // ← Tambah ini
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        }

        if ($('#tableProses tbody tr').length > 0 && !$('#tableProses tbody tr td[colspan]').length) {
            $('#tableProses').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                lengthMenu: [5, 10, 25, 50],
                destroy: true, // ← Tambah ini
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        }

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

<?= $this->endSection() ?>