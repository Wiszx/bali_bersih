<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-user text-primary"></i> Detail User</h4>
            <p class="text-muted mb-0">Informasi lengkap pengguna</p>
        </div>
        <a href="<?= site_url('admin/user') ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- User Info Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fa fa-id-card"></i> Informasi User</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200"><i class="fa fa-user text-primary"></i> Username</th>
                            <td>: <strong><?= esc($user['username']) ?></strong></td>
                        </tr>
                        <tr>
                            <th ><i class="fa fa-id-badge text-success"></i> Nama Lengkap</th>
                            <td>: <?= esc($user['nama']) ?></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-envelope text-info"></i> Email</th>
                            <td>: <?= esc($user['email']) ?></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-phone text-warning"></i> No. Telepon</th>
                            <td>:
                                <?php if (!empty($user['telp'])): ?>
                                    <strong><?= esc($user['telp']) ?></strong>
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $user['telp']) ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-success ms-2"
                                        title="Chat WhatsApp">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Belum diisi</span>
                                <?php endif ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200"><i class="fa fa-shield-alt text-danger"></i> Role</th>
                            <td>: <span class="badge bg-info">User</span></td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-calendar-plus text-primary"></i> Terdaftar</th>
                            <td>: <?= date('d F Y, H:i', strtotime($user['created_at'])) ?> WITA</td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-clock text-warning"></i> Terakhir Update</th>
                            <td>: <?= date('d F Y, H:i', strtotime($user['updated_at'])) ?> WITA</td>
                        </tr>
                        <tr>
                            <th><i class="fa fa-check-circle text-success"></i> Status</th>
                            <td>: <span class="badge bg-success">Aktif</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="border-top pt-3 mt-3">
                <h6 class="text-muted mb-3">Quick Actions:</h6>
                <div class="d-flex gap-2">
                    <?php if (!empty($user['email'])): ?>
                        <a href="mailto:<?= esc($user['email']) ?>"
                            class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-envelope"></i> Kirim Email
                        </a>
                    <?php endif ?>

                    <?php if (!empty($user['telp'])): ?>
                        <a href="tel:<?= esc($user['telp']) ?>"
                            class="btn btn-outline-success btn-sm">
                            <i class="fa fa-phone"></i> Telepon
                        </a>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $user['telp']) ?>"
                            target="_blank"
                            class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>


    <!-- Alamat User -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fa fa-map-marker-alt"></i> Alamat User (<?= count($alamat) ?>)</h5>
        </div>
        <div class="card-body">
            <?php if (empty($alamat)): ?>
                <p class="text-muted text-center py-3">User belum menambahkan alamat</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($alamat as $a): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <?php if ($a['status_utama']): ?>
                                        <span class="badge bg-success mb-2">Alamat Utama</span>
                                    <?php endif ?>
                                    <p class="mb-2"><strong><?= esc($a['alamat']) ?></strong></p>

                                    <?php if (!empty($a['fotos'])): ?>
                                        <div class="d-flex gap-1 mb-2">
                                            <?php foreach ($a['fotos'] as $f): ?>
                                                <img src="<?= base_url('uploads/alamat/' . $f['foto']) ?>"
                                                    width="60" height="50"
                                                    style="object-fit:cover; cursor:pointer;"
                                                    class="rounded"
                                                    onclick="previewFoto('<?= base_url('uploads/alamat/' . $f['foto']) ?>')">
                                            <?php endforeach ?>
                                        </div>
                                    <?php endif ?>

                                    <?php if ($a['latitude']): ?>
                                        <a href="https://maps.google.com/?q=<?= $a['latitude'] ?>,<?= $a['longitude'] ?>"
                                            target="_blank" class="btn btn-sm btn-outline-danger">
                                            <i class="fa fa-map-marker-alt"></i> Lihat Lokasi
                                        </a>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    </div>

    <!-- Laporan User -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0"><i class="fa fa-file-alt"></i> Riwayat Laporan (<?= count($laporan) ?>)</h5>
        </div>
        <div class="card-body">
            <?php if (empty($laporan)): ?>
                <p class="text-muted text-center py-3">
                    <i class="fa fa-inbox fa-3x mb-3 d-block"></i>
                    User belum pernah membuat laporan
                </p>
            <?php else: ?>
                <table id="tableLaporan" class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Foto</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>Catatan</th>
                            <th>Status</th>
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
                                        <div class="d-flex gap-1">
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
                                        <span class="badge bg-warning">Diproses</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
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
    // DataTable untuk tabel laporan
    $(document).ready(function() {
        $('#tableLaporan').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [1, 'desc']
            ], // Sort by tanggal descending
            columnDefs: [{
                    orderable: false,
                    targets: [2]
                } // Foto tidak bisa di-sort
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ laporan",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ laporan",
                zeroRecords: "Laporan tidak ditemukan",
                emptyTable: "User belum pernah membuat laporan",
                paginate: {
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });

    function previewFoto(src) {
        document.getElementById('fotoPreview').src = src;
        new bootstrap.Modal(document.getElementById('fotoModal')).show();
    }
</script>



<?= $this->endSection() ?>