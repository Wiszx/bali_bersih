<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Bali Bersih' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        /* 🔥 SIDEBAR FIXED SIZE */
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #1b5e20 0%, #2e7d32 100%);
            min-height: 100vh;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            box-shadow: 4px 0 20px rgba(27, 94, 32, 0.3);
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

        .sidebar a {
            color: #e8f5e8 !important;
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
            background: #4caf50;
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
            border-left: 4px solid #4caf50;
            font-weight: 600;
        }

        .sidebar a i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
            text-align: center;
        }

        /* 🔥 TOPBAR FIX - NO OVERLAP */
        .topbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 18px 30px;
            border-bottom: 2px solid rgba(76, 175, 80, 0.1);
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
            color: #4caf50;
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
            background: linear-gradient(135deg, #1b5e20, #4caf50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i {
            background: linear-gradient(135deg, #4caf50, #66bb6a);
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
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.08), rgba(46, 125, 50, 0.08));
            border-radius: 30px;
            border: 1px solid rgba(76, 175, 80, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            flex-shrink: 0;
        }

        .user-card:hover {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(46, 125, 50, 0.15));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.25);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            border: 2px solid white;
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.3);
            flex-shrink: 0;
        }

        .user-info-text {
            text-align: left;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: #2e7d32;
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

        /* MAIN CONTENT */
        .main-content {
            margin-left: 240px;
            min-height: calc(100vh - 76px);
            padding: 25px;
        }

        /* Fix Leaflet */
        #map {
            height: 300px !important;
            z-index: 0;
            position: relative;
        }

        .leaflet-container {
            z-index: 0;
        }

        .leaflet-top,
        .leaflet-bottom {
            z-index: 400;
        }

        .swal2-container {
            z-index: 1060 !important;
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

        /* 🔥 HAMBURGER BUTTON */
        .btn-hamburger {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1040;
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            border: none;
            border-radius: 12px;
            width: 48px;
            height: 48px;
            color: white;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-hamburger:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.6);
        }

        .btn-hamburger:active {
            transform: scale(0.95);
        }

        /* 🔥 SIDEBAR RESPONSIVE */
        @media (max-width: 768px) {
            .btn-hamburger {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                margin-left: 0;
                padding-left: 80px;
                /* Space untuk hamburger */
            }

            .topbar-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .topbar-left {
                justify-content: center;
                font-size: 12px;
            }

            .topbar-center {
                order: -1;
                /* Title di atas */
            }

            .topbar-right {
                justify-content: center;
            }

            .user-card {
                padding: 8px 15px;
            }

            .user-name {
                font-size: 13px;
            }

            #datetime {
                font-size: 11px;
            }
        }

        /* 🔥 OVERLAY GELAP (MOBILE) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1025;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
    </style>
</head>

<body>
    <!-- SIDEBAR FIXED -->
    <div class="sidebar">
        <div class="sidebar-logo">
            🌱 Bali Bersih
        </div>

        <a href="/dashboard" class="menu-item" data-page="Dashboard">
            <i class="fa fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="/alamat" class="menu-item" data-page="Alamat Saya">
            <i class="fa fa-map-marker-alt"></i>
            <span>Alamat</span>
        </a>

        <a href="/laporan" class="menu-item" data-page="Lapor Sampah">
            <i class="fa fa-trash"></i>
            <span>Lapor Sampah</span>
        </a>

        <a href="/laporan/riwayat" class="menu-item" data-page="Riwayat Laporan">
            <i class="fa fa-clock"></i>
            <span>Riwayat Laporan</span>
        </a>

        <a href="/informasi" class="menu-item" data-page="Informasi">
            <i class="fa fa-info-circle"></i>
            <span>Informasi</span>
        </a>

        <a href="/profil" class="menu-item" data-page="Profil Saya">
            <i class="fa fa-user"></i>
            <span>Profil</span>
        </a>

        <a href="#" class="menu-item" data-page="Logout" onclick="confirmLogout(event)">
            <i class="fa fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>

    <!-- TOPBAR (OUTSIDE SIDEBAR) -->
    <!-- TOPBAR (OUTSIDE SIDEBAR) -->
    <div class="topbar">
        <!-- 🔥 HAMBURGER MENU (MOBILE) -->
        <button class="btn-hamburger" id="btnHamburger">
            <i class="fa fa-bars"></i>
        </button>

        <div class="topbar-grid">
            <!-- LEFT: Waktu -->
            <div class="topbar-left">
                <i class="fa fa-calendar-day"></i>
                <strong id="datetime"></strong>
            </div>

            <!-- CENTER: Page Title -->
            <div class="topbar-center">
                <div class="page-title">
                    <i class="fa fa-home" id="pageIcon"></i>
                    <span id="pageTitle">Dashboard</span>
                </div>
            </div>

            <!-- RIGHT: User -->
            <div class="topbar-right">
                <div class="user-card" onclick="window.location.href='/profil'">
                    <div class="user-avatar">
                        <?= strtoupper(substr(session('nama') ?? 'User', 0, 1)) ?>
                    </div>
                    <div class="user-info-text">
                        <div class="user-name"><?= session('nama') ?? 'User' ?></div>
                        <div class="user-status">● Online</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔥 OVERLAY GELAP (MOBILE) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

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

        // 🔥 HAMBURGER MENU TOGGLE
        $(document).ready(function() {
            const sidebar = $('.sidebar');
            const overlay = $('#sidebarOverlay');
            const btnHamburger = $('#btnHamburger');

            // Toggle sidebar
            btnHamburger.on('click', function() {
                sidebar.toggleClass('active');
                overlay.toggleClass('active');
            });

            // Close sidebar saat klik overlay
            overlay.on('click', function() {
                sidebar.removeClass('active');
                overlay.removeClass('active');
            });

            // Close sidebar saat klik menu
            $('.menu-item').on('click', function() {
                if ($(window).width() <= 768) {
                    sidebar.removeClass('active');
                    overlay.removeClass('active');
                }
            });
        });

        // 🔥 LOGOUT CONFIRMATION
        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin ingin keluar?',
                text: 'Anda akan keluar dari sistem Bali Bersih',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-sign-out-alt"></i> Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/logout';
                }
            });
        }

        // 🔥 AUTO ACTIVE MENU
        $(document).ready(function() {
            const currentPath = window.location.pathname;
            let activeFound = false;

            const menuItems = $('.menu-item').toArray().sort((a, b) => {
                const hrefA = $(a).attr('href');
                const hrefB = $(b).attr('href');
                return hrefB.length - hrefA.length;
            });

            $(menuItems).each(function() {
                const href = $(this).attr('href');
                const pageTitle = $(this).data('page');
                const icon = $(this).find('i').attr('class');

                if (href === '#') return true;

                if (currentPath === href) {
                    $('.menu-item').removeClass('active');
                    $(this).addClass('active');
                    $('#pageTitle').text(pageTitle);
                    $('#pageIcon').attr('class', icon);
                    activeFound = true;
                    return false;
                }

                if (currentPath.startsWith(href)) {
                    $('.menu-item').removeClass('active');
                    $(this).addClass('active');
                    $('#pageTitle').text(pageTitle);
                    $('#pageIcon').attr('class', icon);
                    activeFound = true;
                    return false;
                }
            });

            if (!activeFound) {
                $('.menu-item[href="/dashboard"]').addClass('active');
            }
        });
    </script>

</body>

</html>