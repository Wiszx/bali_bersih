<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
            // confirmButtonColor: '#2e7d32'
        });
    </script>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= session()->getFlashdata('error') ?>',
            timer: 2000,
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timerProgressBar: true
            // confirmButtonColor: '#2e7d32'
        });
    </script>
<?php endif ?>

<script>
    function hapusAlamat(id) {
        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data alamat akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/alamat/delete/' + id;
            }
        });
    }
</script>

<div class="d-flex justify-content-between mb-3">
    <h4>Alamat Saya</h4>
    <!-- <a href="/dashboard" class="btn btn-secondary">
        <i class="fa fa-arrow-left"></i> Dashboard
    </a> -->
</div>

<!-- FORM TAMBAH ALAMAT -->
<div class="card mb-4">
    <div class="card-body">
        <form method="post" action="/alamat/store" enctype="multipart/form-data">

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" id="lat_input" class="form-control" placeholder="Klik peta atau isi manual">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" id="lng_input" class="form-control" placeholder="Klik peta atau isi manual">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Link Google Maps</label>
                        <input type="text" id="maps_link" name="maps_link" class="form-control" readonly>
                    </div>
                </div>
            </div>


            <div class="mb-3">
                <label class="form-label">Alamat Lengkap <small class="text-success">(Otomatis dari peta)</small></label>
                <textarea name="alamat" id="alamat_auto" class="form-control" rows="3" placeholder="Alamat akan muncul otomatis setelah klik peta..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Tentukan Lokasi (Klik Peta)</label>
                <div id="map" style="height:300px;border-radius:10px;"></div>
                <small class="text-muted">Klik peta untuk menentukan lokasi rumah</small>
            </div>

            <!-- FOTO -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Alamat/Lokasi (maks 3)</label>
                <div class="input-group mb-2">
                    <input type="file" id="fotoInput" name="foto[]" class="form-control" accept="image/*" multiple>
                    <button type="button" id="tambahFoto" class="btn btn-outline-success">
                        <i class="fa fa-plus"></i> Tambah Foto
                    </button>
                </div>
                <small class="text-muted d-block">Pilih maksimal 3 foto. Preview akan muncul di bawah.</small>
                <div id="previewFoto" class="d-flex flex-wrap gap-2 mt-3"></div>
            </div>

            <!-- Modal preview besar -->
            <div class="modal fade" id="previewModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-body text-center">
                            <img id="previewModalImg" src="" style="max-width:100%;">
                        </div>
                    </div>
                </div>
            </div>


            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="status_utama" value="1">
                <label class="form-check-label">Jadikan alamat utama</label>
            </div>

            <button class="btn btn-success">
                <i class="fa fa-save"></i> Simpan Alamat
            </button>
        </form>
    </div>
</div>

<!-- TABEL ALAMAT -->
<div class="card">
    <div class="card-body">
        <table id="alamatTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Alamat & Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alamat as $a): ?>
                    <tr>
                        <td>
                            <?php if (!empty($a['fotos'])): ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($a['fotos'] as $idx => $f): ?>
                                        <?php if ($idx >= 3) break; ?>
                                        <img src="/uploads/alamat/<?= esc($f['foto']) ?>"
                                            class="img-thumbnail"
                                            style="width:60px; cursor:pointer"
                                            onclick="showBigFoto('/uploads/alamat/<?= esc($f['foto']) ?>')">
                                    <?php endforeach ?>
                                </div>
                            <?php else: ?>
                                -
                            <?php endif ?>
                        </td>
                        <td>
                            <div><?= esc($a['alamat']) ?></div>
                            <?php if (!empty($a['maps_link'])): ?>
                                <div>
                                    <a href="<?= esc($a['maps_link']) ?>" target="_blank">Lihat di Google Maps</a>
                                </div>
                            <?php endif ?>
                        </td>
                        <td>
                            <?= $a['status_utama']
                                ? '<span class="badge bg-success">Utama</span>'
                                : '-' ?>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm"
                                onclick="window.location.href='<?= site_url('alamat/detail/' . $a['id_alamat']) ?>'"
                                title="Detail">
                                <i class="fa fa-eye"></i>
                            </button>

                            <button class="btn btn-warning btn-sm"
                                onclick="window.location.href='<?= site_url('alamat/edit/' . $a['id_alamat']) ?>'"
                                title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>

                            <button class="btn btn-danger btn-sm btn-hapus"
                                onclick="hapusAlamat(<?= $a['id_alamat'] ?>)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>

                    </tr>
                <?php endforeach ?>
            </tbody>

        </table>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var map = L.map('map').setView([-8.409518, 115.188919], 13); // Bali
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var marker;

        function updateHiddenAndLink(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('lat_input').value = lat.toFixed(6);
            document.getElementById('lng_input').value = lng.toFixed(6);
            document.getElementById('maps_link').value = 'https://www.google.com/maps?q=' + lat.toFixed(6) + ',' + lng.toFixed(6);

            // 🔥 REVERSE GEOCODING: Dapatkan alamat lengkap dari koordinat
            reverseGeocode(lat, lng);
        }

        async function reverseGeocode(lat, lng) {
            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=id`
                );
                const data = await response.json();

                if (data && data.display_name) {
                    // Format alamat Indonesia-friendly
                    const alamat = data.display_name;
                    document.getElementById('alamat_auto').value = alamat;

                    // Optional: tampilkan popup di marker
                    if (marker) {
                        marker.bindPopup(`<b>${alamat}</b><br>Lat: ${lat.toFixed(6)}<br>Lng: ${lng.toFixed(6)}`).openPopup();
                    }
                } else {
                    document.getElementById('alamat_auto').value = `Lokasi: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }
            } catch (error) {
                console.log('Reverse geocoding error:', error);
                document.getElementById('alamat_auto').value = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
            }
        }


        map.on('click', function(e) {
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng, {
                    draggable: true
                }).addTo(map);
                marker.on('dragend', function(ev) {
                    var pos = ev.target.getLatLng();
                    updateHiddenAndLink(pos.lat, pos.lng);
                });
            }
            updateHiddenAndLink(e.latlng.lat, e.latlng.lng);
        });

        // jika user edit manual lat/lng → update marker
        function moveMarkerFromInput() {
            var lat = parseFloat(document.getElementById('lat_input').value);
            var lng = parseFloat(document.getElementById('lng_input').value);
            if (isNaN(lat) || isNaN(lng)) return;
            var latlng = L.latLng(lat, lng);

            if (marker) {
                marker.setLatLng(latlng);
            } else {
                marker = L.marker(latlng, {
                    draggable: true
                }).addTo(map);
                marker.on('dragend', function(ev) {
                    var pos = ev.target.getLatLng();
                    updateHiddenAndLink(pos.lat, pos.lng);
                });
            }
            map.setView(latlng, 16);
            updateHiddenAndLink(lat, lng);
        }

        document.getElementById('lat_input').addEventListener('change', moveMarkerFromInput);
        document.getElementById('lng_input').addEventListener('change', moveMarkerFromInput);


        // 🔥 FOTO HANDLER (FIX BENAR)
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

            // 🔥 SLICE dulu baru render (max 3)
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

            // Info jumlah foto
            const info = document.createElement('small');
            info.className = 'text-muted d-block mt-2';
            info.textContent = `Foto terpilih: ${fotoFiles.length}/${maxFoto}`;
            previewFoto.appendChild(info);
        }

        // 🔥 UPDATE INPUT FILES (transfer ke input real)
        function updateInputFiles() {
            const dataTransfer = new DataTransfer();

            // 🔥 HANYA ambil 3 pertama
            fotoFiles.slice(0, maxFoto).forEach(file => {
                dataTransfer.items.add(file);
            });

            fotoInput.files = dataTransfer.files;
            console.log('Files di input:', fotoInput.files.length);
        }

        fotoInput.addEventListener('change', (e) => {
            const selectedFiles = Array.from(e.target.files);

            // 🔥 FIX: cek sisa slot dulu
            const remainingSlots = maxFoto - fotoFiles.length;

            if (remainingSlots <= 0) {
                Swal.fire('Maksimal 3 foto!', 'Hapus foto lama dulu jika ingin ganti.', 'warning');
                fotoInput.value = ''; // reset
                return;
            }

            // Ambil sesuai sisa slot
            const filesToAdd = selectedFiles.slice(0, remainingSlots);

            filesToAdd.forEach(file => {
                fotoFiles.push(file);
            });

            if (selectedFiles.length > remainingSlots) {
                Swal.fire('Info', `Hanya ${remainingSlots} foto yang ditambahkan (maks 3 total)`, 'info');
            }

            renderPreviewFoto();
            updateInputFiles();
            fotoInput.value = ''; // reset input
        });

        // Tombol Tambah Foto
        btnTambahFoto.addEventListener('click', () => {
            if (fotoFiles.length >= maxFoto) {
                Swal.fire('Maksimal 3 foto!', 'Hapus foto lama dulu jika ingin ganti.', 'warning');
                return;
            }
            fotoInput.click();
        });

        // 🔥 SEBELUM SUBMIT: PASTIKAN FILES MASUK
        const form = document.querySelector('form[action="/alamat/store"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (fotoFiles.length > maxFoto) {
                    fotoFiles = fotoFiles.slice(0, maxFoto);
                }
                updateInputFiles(); // Final sync

                console.log('Submit dengan files:', fotoInput.files.length);

                // Debug alert
                if (fotoInput.files.length === 0) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Belum ada foto',
                        text: 'Silakan pilih foto terlebih dahulu atau lanjutkan tanpa foto',
                        showCancelButton: true,
                        confirmButtonText: 'Lanjut tanpa foto',
                        cancelButtonText: 'Pilih foto'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                }
            });
        }
    });


    $(function() {
        $('#alamatTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [5, 10, 25, 50],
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
    });

    function showBigFoto(src) {
        previewModalImg.src = src;
        previewModal.show();
    }
</script>


<?= $this->endSection() ?>