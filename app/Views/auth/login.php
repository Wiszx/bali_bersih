<?php if (session('error_admin')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: '<?= session('error_admin') ?>',
            confirmButtonColor: '#dc3545'
        });
    </script>
<?php endif ?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Bali Bersih</title>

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

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }

        .btn-green {
            background: #2e7d32;
            color: #fff;
            border: none;
        }

        .btn-green:hover {
            background: #1b5e20;
        }

        .form-control {
            border-radius: 0;
        }

        .input-group-text {
            background: #f1f1f1;
            border-radius: 0;
            cursor: pointer;
        }

        .title {
            font-weight: 600;
            color: #2e7d32;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

    <div class="login-box">
        <div class="text-center mb-4">
            <h3 class="title">🌱 Bali Bersih</h3>
            <small class="text-muted">Aplikasi Pengelolaan Sampah</small>
        </div>

        <form method="post" action="/login">
            <div class="mb-3">
                <label class="form-label">Username / Email</label>
                <input type="text" name="login" class="form-control" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text" onclick="togglePass()">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-green w-100 py-2">
                <i class="fa fa-sign-in-alt me-1"></i> Login
            </button>

            <div class="text-center mt-3">
                <a href="/register" class="text-decoration-none">Belum punya akun? Daftar</a>
            </div>
        </form>
    </div>

    <!-- SWEETALERT -->
    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal Login',
                text: '<?= session()->getFlashdata('error') ?>',
                timer: 2000,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                timerProgressBar: true,
                confirmButtonColor: '#2e7d32'
            });
        </script>
    <?php endif ?>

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
            }).then(() => {
                window.location.href = "/dashboard";
            });
        </script>
    <?php endif ?>

    <?php if (session('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: '<?= session('error') ?>',
                timer: 2000,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                timerProgressBar: true
                // confirmButtonColor: '#2e7d32'
            });
        </script>
    <?php endif ?>


    <script>
        function togglePass() {
            let p = document.getElementById('password');
            p.type = p.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>