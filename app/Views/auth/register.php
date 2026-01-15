<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Bali Bersih</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #1b5e20, #66bb6a);
        }
        .register-box {
            width: 100%;
            max-width: 520px;
            background: #fff;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,.25);
        }
        .form-control {
            border-radius: 0;
        }
        .input-group-text {
            border-radius: 0;
            cursor: pointer;
            background: #f1f1f1;
        }
        .btn-green {
            background: #2e7d32;
            color: #fff;
            border: none;
        }
        .btn-green:hover {
            background: #1b5e20;
        }
        .title {
            font-weight: 600;
            color: #2e7d32;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="register-box">
    <div class="text-center mb-4">
        <h3 class="title">🌱 Bali Bersih</h3>
        <small class="text-muted">Daftar Akun Masyarakat</small>
    </div>

    <form method="post" action="/register">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">No WhatsApp</label>
            <input type="text" name="telp" class="form-control" value="<?= old('telp') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email (opsional)</label>
            <input type="email" name="email" class="form-control" value="<?= old('email') ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" id="p1" name="password" class="form-control" required>
                    <span class="input-group-text" onclick="toggle('p1')">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <input type="password" id="p2" name="confirm" class="form-control" required>
                    <span class="input-group-text" onclick="toggle('p2')">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>
            </div>
        </div>

        <button class="btn btn-green w-100 py-2">
            <i class="fa fa-user-plus me-1"></i> Daftar
        </button>

        <div class="text-center mt-3">
            <a href="/login" class="text-decoration-none">
                <i class="fa fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </form>
</div>

<!-- SWEETALERT ERROR -->
<?php if(session()->getFlashdata('errors')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Registrasi Gagal',
    html: '<?= implode("<br>", session()->getFlashdata("errors")) ?>',
    timer: 2000,
    showConfirmButton: true,
    confirmButtonText: 'OK',
    timerProgressBar: true
    // confirmButtonColor: '#2e7d32'
});
</script>
<?php endif ?>



<!-- SWEETALERT SUCCESS -->
<?php if(session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= session()->getFlashdata("success") ?>',
    timer: 2000,
    showConfirmButton: true,
    confirmButtonText: 'OK',
    timerProgressBar: true
}).then(() => {
    window.location.href = "/login";
});
</script>
<?php endif ?>

<script>
function toggle(id) {
    let i = document.getElementById(id);
    i.type = i.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
