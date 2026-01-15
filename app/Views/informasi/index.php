<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- GUNAKAN DATA DARI CONTROLLER -->
<?php
$jadwal = $jadwal ?? [];
$pemilahan = $pemilahan ?? [];
$video_url = $video_url ?? 'https://www.youtube.com/embed/37Yj84NjCGU';
?>

<style>
    /* PERFECT SPACING */
    .section-gap {
        padding: 2.5rem 0;
    }

    .card-gap {
        margin-bottom: 2rem;
    }

    /* COLORS CLEAN */
    :root {
        --green-main: #059669;
        --green-light: #d1fae5;
        --gray-light: #f8fafc;
        --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* HERO CLEAN */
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

    /* TABLE SIMPLE */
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

    /* BADGES */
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

    /* LOGO HEADER BESAR */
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

    /* LOGO PEMILAHAN BESAR */
    .logo-pemilahan {
        width: 80px !important;
        height: 80px !important;
        font-size: 2.5rem !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
        border: 3px solid !important;
    }

    /* ICON KHUSUS PEMILAHAN */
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

    /* BADGE JENIS BESAR */
    .badge-jenis {
        font-size: 0.85rem !important;
        padding: 0.5rem 1rem !important;
        min-width: 90px;
        text-align: center;
    }

    /* LOGO HEADER PEMILAHAN */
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

    /* ICON PASTI MUNcul */
    .logo-header-success i {
        font-size: 1.6rem !important;
        color: white !important;
    }

    /* BERITA PERFECT */
    .card-clean {
        border-radius: 16px !important;
        overflow: hidden;
        height: 100%;
    }

    .object-fit-cover {
        object-fit: cover !important;
        transition: transform 0.3s ease;
    }

    .card-clean:hover .object-fit-cover {
        transform: scale(1.05);
    }

    .top-12px {
        top: 12px;
    }

    .end-12px {
        right: 12px;
    }

    /* TEXT CLAMP 2 LINE */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .lh-tight {
        line-height: 1.3 !important;
    }

    .lh-sm {
        line-height: 1.4 !important;
    }

    /* X-SMALL TEXT */
    .x-small {
        font-size: 0.75rem;
    }
</style>

<div class="container-fluid px-3 px-lg-4">

    <!-- HERO SAMAKAN STYLE -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-center p-4 bg-white rounded-4 shadow-lg card-clean">
                <div class="logo-header text-center me-4">
                    <i class="fa fa-recycle fa-3x text-success"></i>
                </div>
                <div class="text-center text-lg-start">
                    <h1 class="h3 fw-bold mb-2 text-success">Informasi Sampah Bali</h1>
                    <p class="lead text-muted mb-0 fs-6">Jadwal lengkap • Pemilahan • Berita terkini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- JADWAL & PEMILAHAN -->
    <div class="row g-4 g-lg-5">

        <!-- JADWAL - ORGANIK/ANORGANIK/CAMPUR -->
        <div class="col-lg-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <!-- HEADER JADWAL - LOGO BIRU BESAR -->
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="logo-header">
                            <i class="fa fa-calendar-day"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Jadwal Pengangkutan</h5>
                            <small class="text-muted">Denpasar • WITA</small>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <!-- JADWAL - DYNAMIC -->
                        <table class="table table-simple w-100">
                            <thead>
                                <tr>
                                    <th>Hari</th>
                                    <th>Jenis</th>
                                    <th>Pagi</th>
                                    <th>Sore</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari):
                                    $item = $jadwal[$hari] ?? ['libur' => true];
                                    $isLibur = $item['libur'] ?? false;
                                ?>
                                    <tr <?= $isLibur ? 'class="bg-light"' : '' ?>>
                                        <td><strong><?= $hari ?></strong></td>
                                        <?php if ($isLibur): ?>
                                            <td colspan="3" class="text-center py-3">
                                                <i class="fa fa-coffee fa-lg text-muted mb-1 d-block"></i>
                                                <small class="text-muted fw-semibold">Libur</small>
                                            </td>
                                        <?php else: ?>
                                            <td>
                                                <span class="badge badge-sort <?= $item['jenis'] == 'Organik' ? 'bg-success' : ($item['jenis'] == 'Anorganik' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                                    <i class="fa <?= $item['jenis'] == 'Organik' ? 'fa-leaf' : ($item['jenis'] == 'Anorganik' ? 'fa-recycle' : 'fa-trash-alt') ?> me-1"></i>
                                                    <?= $item['jenis'] ?>
                                                </span>
                                            </td>
                                            <td><strong><?= $item['pagi'] ?></strong></td>
                                            <td><strong><?= $item['sore'] ?></strong></td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PEMILAHAN - LOGO BESAR + TEKS BANYAK -->
        <div class="col-lg-6">
            <div class="card card-clean h-100">
                <div class="card-body p-4">
                    <!-- HEADER PEMILAHAN - LOGO HIJAU BESAR -->
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="logo-header-success">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Pemilahan Sampah</h5>
                            <small class="text-muted">Organik • Anorganik • Campur</small>
                        </div>
                    </div>


                    <div class="row g-3 mb-4 text-center">
                        <!-- ORGANIK - LOGO HIJAU BESAR -->
                        <div class="col-4">
                            <div class="sorting-logo border-success icon-organik logo-pemilahan">
                                <i class="fa fa-leaf"></i>
                            </div>
                            <h6 class="fw-bold text-success mb-3">ORGANIK</h6>
                            <ul class="list-unstyled text-muted small mb-3">
                                <li>• Sisa makanan</li>
                                <li>• Kulit buah</li>
                                <li>• Sayuran busuk</li>
                                <li>• Daun kering</li>
                                <li>• Bonggol jagung</li>
                            </ul>
                            <span class="badge badge-sort bg-success fs-6 px-3 py-2">Ember Hijau</span>
                        </div>

                        <!-- ANORGANIK - LOGO KUNING BESAR -->
                        <div class="col-4">
                            <div class="sorting-logo border-warning icon-anorganik logo-pemilahan">
                                ♻️
                            </div>
                            <h6 class="fw-bold text-warning mb-3">ANORGANIK</h6>
                            <ul class="list-unstyled text-muted small mb-3">
                                <li>• Botol PET</li>
                                <li>• Kertas bersih</li>
                                <li>• Kardus</li>
                                <li>• Kaleng minuman</li>
                                <li>• Plastik kemasan</li>
                            </ul>
                            <span class="badge badge-sort bg-warning text-dark fs-6 px-3 py-2">Karung Kuning</span>
                        </div>

                        <!-- CAMPUR - LOGO ABU BESAR -->
                        <div class="col-4">
                            <div class="sorting-logo border-secondary icon-campur logo-pemilahan">
                                🗑️
                            </div>
                            <h6 class="fw-bold text-secondary mb-3">CAMPUR</h6>
                            <ul class="list-unstyled text-muted small mb-3">
                                <li>• Baterai bekas</li>
                                <li>• Masker medis</li>
                                <li>• Popok bayi</li>
                                <li>• Pecahan kaca</li>
                                <li>• Obat kadaluarsa</li>
                            </ul>
                            <span class="badge badge-sort bg-secondary fs-6 px-3 py-2">Plastik Abu</span>
                        </div>
                    </div>

                    <!-- VIDEO BARU - 100% MUNcul -->
                    <div class="mt-4 pt-3 border-top border-light">
                        <div class="text-center">
                            <h6 class="fw-bold text-primary mb-3">📹 Cara Memilah Sampah</h6>
                            <!-- VIDEO DYNAMIC -->
                            <div class="video-embed mx-auto" style="width: 100%; max-width: 320px; height: 180px;">
                                <iframe src="<?= $video_url ?>" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <small class="text-muted mt-2 d-block"></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- BERITA -->
    <div class="row">
        <!-- <div class="col-12 mb-5">
            <div class="d-flex align-items-center justify-content-center p-3 p-lg-4 bg-white rounded-4 shadow card-clean mx-auto" style="max-width: 500px;">
                <div class="logo-header text-center me-3 me-lg-4 mb-2 mb-lg-0">
                    <i class="fa fa-newspaper fa-2x text-primary"></i>
                </div>
                <div class="text-center text-lg-start">
                    <h3 class="h4 fw-bold mb-1 text-dark lh-1">Berita Terkini</h3>
                    <p class="text-muted small mb-0">Update lingkungan dan pengelolaan sampah Bali</p>
                </div>
            </div>
        </div> -->


        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4">
            <?php foreach ($berita as $b): ?>
                <div class="col">
                    <div class="card card-clean h-100">
                        <img src="<?= $b['gambar'] ?>" class="img-news card-img-top" alt="<?= esc($b['judul']) ?>">
                        <div class="card-body p-3 pt-4">
                            <span class="badge badge-sort bg-success"><?= esc($b['sumber']) ?></span>
                            <h6 class="mt-2 mb-3 fw-semibold lh-sm small"><?= esc($b['judul']) ?></h6>
                            <p class="text-muted x-small lh-base mb-3"><?= esc($b['deskripsi']) ?></p>
                            <a href="<?= $b['link'] ?>" target="_blank" class="btn btn-outline-success btn-sm px-3 py-1">
                                <i class="fa fa-eye me-1"></i>Baca
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>