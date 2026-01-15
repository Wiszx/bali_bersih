<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- SELECT2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* Select2 Custom Style */
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        min-height: 38px;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-success">
            <i class="fa fa-trash"></i> Lapor Sampah
        </h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="<?= site_url('laporan/simpan') ?>" method="post" enctype="multipart/form-data" id="formLaporan">

                <!-- ALAMAT (SELECT2 + FOTO) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Alamat <span class="text-danger">*</span></label>
                    <select name="id_alamat" id="alamatSelect" class="form-select" required>
                        <?php
                        $alamatUtama = null;
                        foreach ($alamat as $a) {
                            if ($a['status_utama'] == 1) {
                                $alamatUtama = $a;
                                break;
                            }
                        }
                        ?>
                        <?php foreach ($alamat as $a): ?>
                            <option value="<?= $a['id_alamat'] ?>"
                                data-alamat="<?= esc($a['alamat']) ?>"
                                data-lat="<?= $a['latitude'] ?>"
                                data-lng="<?= $a['longitude'] ?>"
                                data-utama="<?= $a['status_utama'] ?>"
                                data-foto="<?= $a['foto'] ?? '' ?>"
                                <?= ($a['status_utama'] == 1) ? 'selected' : '' ?>>
                                <?= esc($a['alamat']) ?> <?= $a['status_utama'] ? '⭐ Utama' : '' ?>
                            </option>
                        <?php endforeach ?>
                    </select>

                    <!-- INFO + FOTO ALAMAT -->
                    <div id="alamatInfo" class="alert alert-success mt-3 <?= $alamatUtama ? '' : 'd-none' ?>">
                        <?php if ($alamatUtama): ?>
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <b>Alamat:</b> <?= esc($alamatUtama['alamat']) ?><br>
                                    <b>Status:</b> Alamat Utama ⭐<br>
                                    <a target="_blank" href="https://maps.google.com/?q=<?= $alamatUtama['latitude'] ?>,<?= $alamatUtama['longitude'] ?>" class="text-success me-3">
                                        <i class="fa fa-map-marker"></i> Lihat Lokasi
                                    </a>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <?php if (!empty($alamatUtama['foto'])): ?>
                                        <img src="<?= base_url('uploads/alamat/' . $alamatUtama['foto']) ?>"
                                            class="img-thumbnail rounded me-2 foto-alamat"
                                            style="width: 60px; height: 45px; object-fit: cover; cursor: pointer;"
                                            alt="Foto Alamat"
                                            onclick="openAlamatModal('<?= base_url('uploads/alamat/' . $alamatUtama['foto']) ?>')">
                                        <small class="text-muted">Foto Alamat</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- MODAL FOTO ALAMAT -->
                <div class="modal fade" id="alamatModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Foto Alamat</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center p-5">
                                <img id="alamatModalImg" src="" class="img-fluid rounded shadow" style="max-height: 70vh;">
                            </div>
                        </div>
                    </div>
                </div>


                <!-- KATEGORI (SELECT2 + DEFAULT ORGANIK) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori Sampah <span class="text-danger">*</span></label>
                    <select name="kategori_sampah" id="kategoriSelect" class="form-select" required>
                        <?php
                        $organikVal = '';
                        foreach ($kategori as $k) {
                            if (stripos($k['description'], 'organik') !== false && stripos($k['description'], 'anorganik') === false) {
                                $organikVal = $k['code_val'];
                                break;
                            }
                        }
                        ?>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['code_val'] ?>" <?= ($k['code_val'] == $organikVal) ? 'selected' : '' ?>>
                                <?= $k['description'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <!-- FOTO -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Sampah (maks 3) <span class="text-danger">*</span></label>
                    <div class="input-group mb-2">
                        <input type="file" id="fotoInput" name="foto[]" class="form-control" accept="image/*" multiple>
                        <button type="button" id="tambahFoto" class="btn btn-outline-success">
                            <i class="fa fa-plus"></i> Tambah Foto
                        </button>
                    </div>
                    <small class="text-muted d-block">Pilih maksimal 3 foto. Preview akan muncul di bawah.</small>
                    <div id="previewFoto" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>

                <!-- Modal preview -->
                <div class="modal fade" id="previewModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-body text-center">
                                <img id="previewModalImg" src="" style="max-width:100%;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CATATAN -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika ada..."></textarea>
                </div>

                <!-- SUBMIT -->
                <div class="text-end">
                    <button class="btn btn-success px-4" type="submit">
                        <i class="fa fa-paper-plane"></i> Kirim Laporan
                    </button>




                </div>
            </form>
        </div>
    </div>
</div>

<!-- SELECT2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // 🔥 INIT SELECT2
        $('#alamatSelect').select2({
            theme: 'bootstrap-5',
            placeholder: 'Pilih alamat...',
            allowClear: false,
            width: '100%'
        });

        $('#kategoriSelect').select2({
            theme: 'bootstrap-5',
            placeholder: 'Pilih kategori...',
            allowClear: false,
            width: '100%'
        });

        // 🔥 SELECT ALAMAT HANDLER + FOTO
        $('#alamatSelect').on('change', function() {
            let opt = this.options[this.selectedIndex];
            if (!opt.value) {
                $('#alamatInfo').addClass('d-none').html('');
                return;
            }

            let fotoHtml = '';
            if (opt.dataset.foto) {
                fotoHtml = `
                <img src="${opt.dataset.foto}" 
                     class="img-thumbnail rounded me-2 foto-alamat" 
                     style="width: 60px; height: 45px; object-fit: cover; cursor: pointer;" 
                     alt="Foto Alamat" 
                     onclick="openAlamatModal('${opt.dataset.foto}')">
                <small class="text-muted">Foto Alamat</small>
                `;
            }

            let html = `
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <b>Alamat:</b> ${opt.dataset.alamat}<br>
                        <b>Status:</b> ${opt.dataset.utama == 1 ? 'Alamat Utama ⭐' : 'Alamat Biasa'}<br>
                        <a target="_blank" href="https://maps.google.com/?q=${opt.dataset.lat},${opt.dataset.lng}" class="text-success me-3">
                            <i class="fa fa-map-marker"></i> Lihat Lokasi
                        </a>
                    </div>
                    <div class="col-md-4 text-md-end">
                        ${fotoHtml}
                    </div>
                </div>
            `;
            $('#alamatInfo').removeClass('d-none').html(html);
        });

        // 🔥 MODAL ALAMAT FUNCTION
        window.openAlamatModal = function(imgSrc) {
            const modal = new bootstrap.Modal(document.getElementById('alamatModal'));
            document.getElementById('alamatModalImg').src = imgSrc;
            modal.show();
        };

        // 🔥 FOTO HANDLER (SAMA SEPERTI SEBELUMNYA)
        let fotoFiles = [];
        const maxFoto = 3;
        const fotoInput = document.getElementById('fotoInput');
        const btnTambahFoto = document.getElementById('tambahFoto');
        const previewFoto = document.getElementById('previewFoto');

        const previewModalEl = document.getElementById('previewModal');
        let previewModal = null;
        let previewModalImg = null;
        if (previewModalEl) {
            previewModal = new bootstrap.Modal(previewModalEl);
            previewModalImg = document.getElementById('previewModalImg');
        }

        function renderPreviewFoto() {
            previewFoto.innerHTML = '';

            fotoFiles.slice(0, maxFoto).forEach((file, index) => {
                const url = URL.createObjectURL(file);
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                wrapper.style.margin = '5px';

                const img = document.createElement('img');
                img.src = url;
                img.style.width = '120px';
                img.style.height = '90px';
                img.style.objectFit = 'cover';
                img.classList.add('img-thumbnail');
                img.style.cursor = 'pointer';
                img.onclick = () => {
                    if (previewModal && previewModalImg) {
                        previewModalImg.src = url;
                        previewModal.show();
                    }
                };

                const btnDel = document.createElement('button');
                btnDel.type = 'button';
                btnDel.innerHTML = '×';
                btnDel.className = 'btn btn-sm btn-danger position-absolute';
                btnDel.style.top = '2px';
                btnDel.style.right = '2px';
                btnDel.style.zIndex = '10';
                btnDel.onclick = (e) => {
                    e.stopPropagation();
                    fotoFiles.splice(index, 1);
                    renderPreviewFoto();
                    updateInputFiles();
                };

                wrapper.appendChild(img);
                wrapper.appendChild(btnDel);
                previewFoto.appendChild(wrapper);
            });

            const info = document.createElement('small');
            info.className = 'text-muted d-block mt-2';
            info.textContent = `Foto terpilih: ${fotoFiles.length}/${maxFoto}`;
            previewFoto.appendChild(info);
        }

        function updateInputFiles() {
            const dataTransfer = new DataTransfer();
            fotoFiles.slice(0, maxFoto).forEach(file => {
                dataTransfer.items.add(file);
            });
            fotoInput.files = dataTransfer.files;
        }

        fotoInput.addEventListener('change', (e) => {
            const selectedFiles = Array.from(e.target.files);
            const remainingSlots = maxFoto - fotoFiles.length;

            if (remainingSlots <= 0) {
                Swal.fire('Maksimal 3 foto!', 'Hapus foto lama dulu jika ingin ganti.', 'warning');
                fotoInput.value = '';
                return;
            }

            const filesToAdd = selectedFiles.slice(0, remainingSlots);
            filesToAdd.forEach(file => {
                fotoFiles.push(file);
            });

            if (selectedFiles.length > remainingSlots) {
                Swal.fire('Info', `Hanya ${remainingSlots} foto yang ditambahkan (maks 3 total)`, 'info');
            }

            renderPreviewFoto();
            updateInputFiles();
            fotoInput.value = '';
        });

        btnTambahFoto.addEventListener('click', () => {
            if (fotoFiles.length >= maxFoto) {
                Swal.fire('Maksimal 3 foto!', 'Hapus foto lama dulu jika ingin ganti.', 'warning');
                return;
            }
            fotoInput.click();
        });

        // 🔥 SEBELUM SUBMIT
        const form = document.getElementById('formLaporan');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (fotoFiles.length === 0) {
                    e.preventDefault();
                    Swal.fire('Belum ada foto!', 'Minimal upload 1 foto.', 'warning');
                    return;
                }

                if (fotoFiles.length > maxFoto) {
                    fotoFiles = fotoFiles.slice(0, maxFoto);
                }

                updateInputFiles();
            });
        }
    });
</script>

<?= $this->endSection() ?>