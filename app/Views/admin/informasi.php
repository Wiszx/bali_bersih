<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<style>
    /* CSS COPY PASTE DARI USER */
    .section-gap {
        padding: 2.5rem 0;
    }

    .card-gap {
        margin-bottom: 2rem;
    }

    :root {
        --green-main: #059669;
        --green-light: #d1fae5;
        --gray-light: #f8fafc;
        --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* HERO */
    .hero-clean {
        background: linear-gradient(135deg, var(--green-main) 0%, #047857 100%);
        border-radius: 20px;
        box-shadow: var(--shadow-soft);
        padding: 3rem 2rem;
    }

    .hero-clean h1 {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 0.5rem !important;
    }

    @media (min-width: 768px) {
        .hero-clean h1 {
            font-size: 2.5rem;
        }
    }

    /* CARDS */
    .card-clean {
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
        transition: all 0.3s ease;
    }

    .card-clean:hover {
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        transform: translateY(-3px);
    }

    /* TABLE */
    .table-simple td,
    .table-simple th {
        padding: 0.75rem 0.5rem;
        border-color: transparent;
        vertical-align: middle;
    }

    .table-simple thead th {
        background: var(--gray-light);
        font-weight: 600;
        font-size: 0.85rem;
        color: #374151;
    }

    .table-simple tbody tr:hover td {
        background: #f0fdf4;
    }

    /* ICONS BIG */
    .sorting-logo {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 0.75rem;
    }

    .badge-sort {
        padding: 0.4rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .hero-clean {
            margin: -1rem -1rem 2rem;
            border-radius: 0 0 20px 20px;
        }

        .table-simple th:nth-child(3),
        .table-simple th:nth-child(4) {
            display: none;
        }

        .table-simple td:nth-child(3),
        .table-simple td:nth-child(4) {
            display: none;
        }
    }

    /* LOGO HEADER */
    .logo-header {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: white;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        margin-right: 1rem;
    }

    .logo-header-success {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(135deg, #10b981, #059669);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: white !important;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        margin-right: 1rem;
    }

    /* PEMILAHAN */
    .logo-pemilahan {
        width: 80px !important;
        height: 80px !important;
        font-size: 2.5rem !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
        border: 3px solid !important;
    }

    .icon-organik {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        color: white !important;
    }

    .icon-anorganik {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        color: white !important;
    }

    .icon-campur {
        background: linear-gradient(135deg, #6b7280, #4b5563) !important;
        color: white !important;
    }

    /* INPUT KHUSUS ADMIN */
    .admin-input {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        padding: 0.35rem 0.5rem;
        width: 100%;
        transition: all 0.2s;
    }

    .admin-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        outline: none;
    }

    .admin-input:disabled {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
    }
</style>

<div class="container-fluid px-3 px-lg-4">

    <!-- HERO SECTION (Sama User) -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-center p-4 bg-white rounded-4 shadow-lg card-clean">
                <div class="logo-header text-center me-4">
                    <i class="fa fa-cogs fa-3x text-primary"></i>
                </div>
                <div class="text-center text-lg-start">
                    <h1 class="h3 fw-bold mb-2 text-primary">Pengaturan Informasi</h1>
                    <p class="lead text-muted mb-0 fs-6">Kelola Jadwal • Update Video • Preview Tampilan User</p>
                </div>
            </div>
        </div>
    </div>

    <form action="<?= site_url('admin/informasi/update') ?>" method="post" id="formUpdate">
        <?= csrf_field() ?>

        <div class="row g-4 g-lg-5">

            <!-- JADWAL (EDITABLE) -->
            <div class="col-lg-6">
                <div class="card card-clean h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                            <div class="logo-header">
                                <i class="fa fa-calendar-alt"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Edit Jadwal Pengangkutan</h5>
                                <small class="text-muted">Atur jam & jenis sampah per hari</small>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-simple w-100">
                                <thead>
                                    <tr>
                                        <th style="width: 15%">Hari</th>
                                        <th style="width: 30%">Jenis</th>
                                        <th style="width: 20%">Pagi</th>
                                        <th style="width: 20%">Sore</th>
                                        <th style="width: 15%">Libur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                    foreach ($hariList as $h):
                                        $item = $config['jadwal'][$h] ?? ['libur' => false];
                                        $isLibur = $item['libur'] ?? false;
                                    ?>
                                        <tr class="row-jadwal <?= $isLibur ? 'bg-light' : '' ?>">
                                            <td class="fw-bold"><?= $h ?></td>
                                            <td>
                                                <select name="jenis_<?= $h ?>" class="admin-input input-field" <?= $isLibur ? 'disabled' : '' ?>>
                                                    <option value="Organik" <?= ($item['jenis'] == 'Organik') ? 'selected' : '' ?>>Organik</option>
                                                    <option value="Anorganik" <?= ($item['jenis'] == 'Anorganik') ? 'selected' : '' ?>>Anorganik</option>
                                                    <option value="Campur" <?= ($item['jenis'] == 'Campur') ? 'selected' : '' ?>>Campur</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="time" name="pagi_<?= $h ?>" class="admin-input input-field" value="<?= $item['pagi'] ?>" <?= $isLibur ? 'disabled' : '' ?>>
                                            </td>
                                            <td>
                                                <input type="time" name="sore_<?= $h ?>" class="admin-input input-field" value="<?= $item['sore'] ?>" <?= $isLibur ? 'disabled' : '' ?>>
                                            </td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <input class="form-check-input toggle-libur" type="checkbox" name="libur_<?= $h ?>" <?= $isLibur ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PEMILAHAN (STATIC VIEW) & VIDEO (EDITABLE) -->
            <div class="col-lg-6">
                <div class="card card-clean h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                            <div class="logo-header-success">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Pemilahan Sampah</h5>
                                <small class="text-muted">Tampilan User (Static)</small>
                            </div>
                        </div>

                        <!-- STATIC PEMILAHAN (SAMA PERSIS USER) -->
                        <div class="row g-3 mb-4 text-center opacity-75">
                            <div class="col-4">
                                <div class="sorting-logo border-success icon-organik logo-pemilahan">
                                    <i class="fa fa-leaf"></i>
                                </div>
                                <h6 class="fw-bold text-success mb-2 small">ORGANIK</h6>
                                <span class="badge badge-sort bg-success fs-7">Ember Hijau</span>
                            </div>
                            <div class="col-4">
                                <div class="sorting-logo border-warning icon-anorganik logo-pemilahan">♻️</div>
                                <h6 class="fw-bold text-warning mb-2 small">ANORGANIK</h6>
                                <span class="badge badge-sort bg-warning text-dark fs-7">Karung Kuning</span>
                            </div>
                            <div class="col-4">
                                <div class="sorting-logo border-secondary icon-campur logo-pemilahan">🗑️</div>
                                <h6 class="fw-bold text-secondary mb-2 small">CAMPUR</h6>
                                <span class="badge badge-sort bg-secondary fs-7">Plastik Abu</span>
                            </div>
                        </div>

                        <!-- VIDEO EDIT (EDITABLE) -->
                        <div class="mt-4 pt-3 border-top border-light">
                            <h6 class="fw-bold text-primary mb-3"><i class="fa fa-edit me-1"></i>Edit Link Video</h6>
                            <div class="mb-3">
                                <input type="url" name="video_url" class="form-control mb-2" value="<?= $config['pemilahan_video'] ?? '' ?>" placeholder="Link Embed YouTube..." required>
                                <small class="text-muted">Preview:</small>
                            </div>
                            <div class="video-embed mx-auto rounded overflow-hidden shadow-sm" style="width: 100%; max-width: 320px; height: 180px;">
                                <iframe src="<?= $config['pemilahan_video'] ?? '' ?>" frameborder="0" allowfullscreen class="w-100 h-100"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div> <!-- End Row -->

        <!-- TOMBOL SIMPAN FIXED BOTTOM -->
        <div class="fixed-bottom bg-white border-top shadow-lg p-3" style="z-index: 1000;">
            <div class="container d-flex justify-content-end align-items-center">
                <span class="text-muted me-3 small d-none d-md-block"><i class="fa fa-info-circle me-1"></i>Pastikan data sudah benar sebelum simpan</span>
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                    <i class="fa fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </div>
        <div style="margin-bottom: 80px;"></div> <!-- Spacer untuk Fixed Bottom -->

    </form>
</div>

<!-- SWEETALERT & LOGIC -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. Toggle Libur Logic
    document.querySelectorAll('.toggle-libur').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const row = this.closest('.row-jadwal');
            const inputs = row.querySelectorAll('.input-field');

            if (this.checked) {
                row.classList.add('bg-light');
                inputs.forEach(el => {
                    el.disabled = true;
                    el.style.opacity = '0.5';
                });
            } else {
                row.classList.remove('bg-light');
                inputs.forEach(el => {
                    el.disabled = false;
                    el.style.opacity = '1';
                });
            }
        });
    });

    // 2. SweetAlert Success
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
        });
    <?php endif; ?>

    // 3. SweetAlert Error
    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= session()->getFlashdata('error') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
        });
    <?php endif; ?>
</script>

<?= $this->endSection() ?>