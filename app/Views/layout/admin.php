<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin - Bali Bersih' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* 🔥 SIDEBAR ADMIN */
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #1565c0 0%, #1976d2 100%);
            min-height: 100vh;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            box-shadow: 4px 0 20px rgba(21, 101, 192, 0.3);
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar-logo {
            text-align: center;
            padding: 25px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(0, 0, 0, 0.1);
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-logo .badge {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 10px;
            margin-left: 5px;
        }

        .sidebar a {
            color: #e3f2fd !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin: 3px 10px;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            font-size: 15px;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #42a5f5;
            border-radius: 0 4px 4px 0;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        .sidebar a:hover::before {
            transform: scaleY(1);
        }

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #42a5f5;
            font-weight: 600;
        }

        .sidebar a i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
            text-align: center;
        }

        /* 🔥 TOPBAR ADMIN */
        .topbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 18px 30px;
            border-bottom: 2px solid rgba(25, 118, 210, 0.1);
            box-shadow: 0 2px 25px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1020;
            margin-left: 240px;
        }

        .topbar-grid {
            display: grid;
            grid-template-columns: 300px 1fr 300px;
            align-items: center;
            gap: 25px;
        }

        /* LEFT: Waktu */
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #495057;
            min-width: 0;
        }

        .topbar-left i {
            color: #1976d2;
            font-size: 18px;
            flex-shrink: 0;
        }

        #datetime {
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* CENTER: Page Title */
        .topbar-center {
            text-align: center;
            min-width: 0;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #1565c0, #1976d2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i {
            background: linear-gradient(135deg, #1976d2, #42a5f5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 22px;
        }

        /* RIGHT: User Info */
        .topbar-right {
            display: flex;
            justify-content: flex-end;
            min-width: 0;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            background: linear-gradient(135deg, rgba(25, 118, 210, 0.08), rgba(21, 101, 192, 0.08));
            border-radius: 30px;
            border: 1px solid rgba(25, 118, 210, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            flex-shrink: 0;
        }

        .user-card:hover {
            background: linear-gradient(135deg, rgba(25, 118, 210, 0.15), rgba(21, 101, 192, 0.15));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.25);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1976d2, #42a5f5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            border: 2px solid white;
            box-shadow: 0 2px 10px rgba(25, 118, 210, 0.3);
            flex-shrink: 0;
        }

        .user-info-text {
            text-align: left;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: #1565c0;
            font-size: 14px;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-status {
            font-size: 11px;
            color: #6c757d;
        }

        .user-role {
            background: #1976d2;
            color: white;
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 8px;
            margin-top: 2px;
            display: inline-block;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 240px;
            min-height: calc(100vh - 76px);
            padding: 25px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .topbar-grid {
                grid-template-columns: 250px 1fr 250px;
                gap: 15px;
            }

            #datetime {
                font-size: 12px;
            }
        }

        @media (max-width: 992px) {
            .topbar {
                margin-left: 0;
            }

            .topbar-grid {
                grid-template-columns: 1fr;
                gap: 15px;
                text-align: center;
            }

            .topbar-left,
            .topbar-right {
                justify-content: center;
            }

            .page-title {
                font-size: 18px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- SIDEBAR ADMIN -->
    <div class="sidebar">
        <div class="sidebar-logo">
            🛡️ Bali Bersih
            <div class="badge">ADMIN</div>
        </div>

        <a href="/admin/dashboard" class="menu-item" data-page="Dashboard Admin">
            <i class="fa fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <a href="/admin/user" class="menu-item" data-page="Kelola User">
            <i class="fa fa-users"></i>
            <span>User</span>
        </a>

        <a href="/admin/riwayat" class="menu-item" data-page="Riwayat Laporan">
            <i class="fa fa-history"></i>
            <span>Riwayat Laporan</span>
        </a>

        <a href="<?= site_url('admin/informasi') ?>" class="menu-item">
            <i class="fa fa-info-circle"></i>
            <span>Informasi</span>
        </a>

        <a href="/admin/profil" class="menu-item" data-page="Profil Admin">
            <i class="fa fa-user-shield"></i>
            <span>Profil</span>
        </a>

        <a href="#" class="menu-item" data-page="Logout" onclick="confirmLogout(event)">
            <i class="fa fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>


    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-grid">
            <!-- LEFT: Waktu -->
            <div class="topbar-left">
                <i class="fa fa-calendar-day"></i>
                <strong id="datetime"></strong>
            </div>

            <!-- CENTER: Page Title -->
            <div class="topbar-center">
                <div class="page-title">
                    <i class="fa fa-tachometer-alt" id="pageIcon"></i>
                    <span id="pageTitle">Dashboard Admin</span>
                </div>
            </div>

            <!-- RIGHT: User -->
            <div class="topbar-right">
                <div class="user-card" onclick="window.location.href='<?= site_url('admin/profil') ?>'">
                    <div class="user-avatar">
                        <?= strtoupper(substr(session('nama') ?? 'Admin', 0, 1)) ?>
                    </div>
                    <div class="user-info-text">
                        <div class="user-name"><?= session('nama') ?? 'Admin' ?></div>
                        <div class="user-role">ADMINISTRATOR</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('datetime').textContent =
                now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateTime, 1000);
        updateTime();

        // 🔥 LOGOUT CONFIRMATION
        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin ingin keluar?',
                text: 'Anda akan keluar dari panel admin',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-sign-out-alt"></i> Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= site_url('logout') ?>';
                }
            });
        }

        // 🔥 AUTO ACTIVE MENU + UPDATE PAGE TITLE
        $(document).ready(function() {
            const currentPath = window.location.pathname;
            let activeFound = false;

            $('.menu-item').each(function() {
                const href = $(this).attr('href');
                const pageTitle = $(this).data('page');
                const icon = $(this).find('i').attr('class');

                // Skip logout link
                if (href === '#') return true;

                // Check exact match or starts with
                if (currentPath === href ||
                    (href !== '/admin/dashboard' && href !== '/' && currentPath.startsWith(href))) {

                    $('.menu-item').removeClass('active');
                    $(this).addClass('active');

                    // Update page title & icon
                    $('#pageTitle').text(pageTitle);
                    $('#pageIcon').attr('class', icon);

                    activeFound = true;
                    return false;
                }
            });

            // Default ke Dashboard jika tidak ketemu
            if (!activeFound) {
                $('.menu-item[href="<?= site_url('admin/dashboard') ?>"]').addClass('active');
            }
        });
    </script>
</body>

</html>