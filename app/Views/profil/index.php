<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="fa fa-user text-success"></i> Profil Saya</h4>
            <p class="text-muted mb-0">Kelola informasi akun Anda</p>
        </div>
    </div>

    <div class="row">
        <!-- Profil Info Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center">
                    <!-- Avatar -->
                    <div class="mb-3">
                        <div class="mx-auto" style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #4caf50, #66bb6a); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(76,175,80,0.3);">
                            <span style="font-size: 48px; color: white; font-weight: bold;">
                                <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                            </span>
                        </div>
                    </div>

                    <h5 class="mb-1"><?= esc($user['nama']) ?></h5>
                    <p class="text-muted mb-2">
                        <i class="fa fa-at"></i> <?= esc($user['username']) ?>
                    </p>
                    <span class="badge bg-success mb-3">USER</span>

                    <hr>

                    <div class="text-start">
                        <p class="mb-2">
                            <i class="fa fa-envelope text-primary"></i>
                            <small><?= esc($user['email']) ?></small>
                        </p>
                        <?php if (!empty($user['telp'])): ?>
                            <p class="mb-2">
                                <i class="fa fa-phone text-success"></i>
                                <small><?= esc($user['telp']) ?></small>
                            </p>
                        <?php else: ?>
                            <p class="mb-2">
                                <i class="fa fa-phone text-muted"></i>
                                <small class="text-muted">Belum ada nomor telepon</small>
                            </p>
                        <?php endif ?>
                        <p class="mb-2">
                            <i class="fa fa-calendar-plus text-info"></i>
                            <small>Terdaftar: <?= date('d M Y', strtotime($user['created_at'])) ?></small>
                        </p>
                        <p class="mb-0">
                            <i class="fa fa-clock text-warning"></i>
                            <small>Update: <?= date('d M Y H:i', strtotime($user['updated_at'])) ?></small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Edit Profil & Password -->
        <div class="col-md-8">
            <!-- Form Edit Profil -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fa fa-user-edit"></i> Edit Profil</h5>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('profil/update') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                    name="nama"
                                    class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                    value="<?= old('nama', $user['nama']) ?>"
                                    required>
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback"><?= $errors['nama'] ?></div>
                                <?php endif ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text"
                                    class="form-control"
                                    value="<?= esc($user['username']) ?>"
                                    disabled>
                                <small class="text-muted">Username tidak dapat diubah</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                    name="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    value="<?= old('email', $user['email']) ?>"
                                    required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                                <?php endif ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. Telepon</label>
                                <input type="text"
                                    name="telp"
                                    class="form-control <?= isset($errors['telp']) ? 'is-invalid' : '' ?>"
                                    value="<?= old('telp', $user['telp']) ?>"
                                    placeholder="08xxxxxxxxxx">
                                <?php if (isset($errors['telp'])): ?>
                                    <div class="invalid-feedback"><?= $errors['telp'] ?></div>
                                <?php endif ?>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Ubah Password -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fa fa-key"></i> Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('profil/updatePassword') ?>" method="post" id="formPassword">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Lama <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                    name="old_password"
                                    id="oldPassword"
                                    class="form-control"
                                    required>
                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('oldPassword')">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                    name="new_password"
                                    id="newPassword"
                                    class="form-control"
                                    minlength="6"
                                    required>
                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('newPassword')">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                    name="confirm_password"
                                    id="confirmPassword"
                                    class="form-control"
                                    required>
                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('confirmPassword')">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fa fa-key"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle show/hide password
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling.querySelector('i');

        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Validasi form password
    document.getElementById('formPassword').addEventListener('submit', function(e) {
        const newPass = document.getElementById('newPassword').value;
        const confirmPass = document.getElementById('confirmPassword').value;

        if (newPass !== confirmPass) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Password Tidak Cocok!',
                text: 'Konfirmasi password harus sama dengan password baru',
                timer: 2000,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                timerProgressBar: true
            });
        }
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

<?php if (session('errors')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: '<?php
                    $errorList = '';
                    foreach (session('errors') as $error) {
                        $errorList .= '• ' . $error . '<br>';
                    }
                    echo $errorList;
                    ?>'
        });
    </script>
<?php endif ?>

<?= $this->endSection() ?>