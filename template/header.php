<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAYARTANCAP21 - Command Center</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%230f172a'/%3E%3Cpath d='M12 24h40v24H12z' fill='%231e293b'/%3E%3Cpath d='M12 24l20-12 20 12' fill='%230f172a' stroke='%2338bdf8' stroke-width='3'/%3E%3Ctext x='15' y='42' font-family='Arial' font-weight='900' font-size='18' fill='%23ffffff'%3ELT%3C/text%3E%3Ctext x='36' y='42' font-family='Arial' font-weight='900' font-size='18' fill='%23f87171'%3E21%3C/text%3E%3C/svg%3E">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Modern Sidebar */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            width: 260px;
            padding-top: 20px;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1050;
            /* Diperbesar agar di atas elemen lain saat mobile */
            transition: transform 0.3s ease-in-out;
        }

        /* Desain Logo LT21 Unik */
        .sidebar .brand {
            font-size: 2.2rem;
            font-weight: 900;
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #334155;
            margin-bottom: 15px;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .brand-icon {
            color: #38bdf8;
            font-size: 1.8rem;
            filter: drop-shadow(0 0 5px rgba(56, 189, 248, 0.5));
        }

        .brand-text-lt {
            color: #ffffff;
            letter-spacing: -2px;
        }

        .brand-text-21 {
            color: #f87171;
            font-style: italic;
            letter-spacing: -1px;
            margin-left: -2px;
        }

        .sidebar p.menu-label {
            color: #94a3b8;
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.08em;
            padding: 0 25px;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 25px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            border-left: 4px solid #38bdf8;
        }

        .sidebar i.menu-icon {
            margin-right: 12px;
            width: 22px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar .fitur-badge {
            font-size: 0.65rem;
            background-color: #334155;
            color: #94a3b8;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: auto;
            font-weight: 600;
        }

        .sidebar a.active .fitur-badge {
            background-color: #0ea5e9;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px 40px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out, padding 0.3s;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        /* Components */
        .card-custom {
            border: none;
            border-radius: 12px;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        /* Tombol Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1e293b;
            cursor: pointer;
            padding: 0;
            margin-right: 15px;
        }

        /* Overlay Hitam untuk Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* RESPONSIVE MEDIA QUERIES (HP & Tablet) */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                /* Sembunyikan sidebar ke kiri */
            }

            .sidebar.show {
                transform: translateX(0);
                /* Munculkan sidebar saat aktif */
            }

            .main-content {
                margin-left: 0;
                /* Penuhi lebar layar */
                padding: 20px 15px;
            }

            .mobile-toggle {
                display: block;
                /* Tampilkan tombol hamburger */
            }

            .sidebar-overlay.show {
                display: block;
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div class="sidebar" id="mainSidebar">
        <div class="brand" onclick="window.location.href='index.php'" style="cursor: pointer;" title="Kembali ke Dashboard">
            <i class="fa-solid fa-film brand-icon"></i>
            <div><span class="brand-text-lt">LT</span><span class="brand-text-21">21</span></div>
        </div>


        <p class="menu-label">Menu Utama</p>
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-pie menu-icon text-info"></i> Dashboard Utama
        </a>
        <a href="crud_film.php" class="<?= basename($_SERVER['PHP_SELF']) == 'crud_film.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-database menu-icon text-info"></i> Kelola Master Film
        </a>

        <p class="menu-label">Operasional Kasir (POS)</p>
        <a href="reservation.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reservation.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-ticket menu-icon text-warning"></i> Kasir Tiket Film
        </a>
        <a href="fnb.php" class="<?= basename($_SERVER['PHP_SELF']) == 'fnb.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-burger menu-icon text-warning"></i> Kasir F&B
        </a>

        <p class="menu-label">Database Lanjutan</p>
        <a href="log_audit.php" class="<?= basename($_SERVER['PHP_SELF']) == 'log_audit.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-user-shield menu-icon text-danger"></i> Log Audit Karyawan
        </a>
        <a href="summary.php" class="<?= basename($_SERVER['PHP_SELF']) == 'summary.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-arrows-spin menu-icon text-danger"></i> Rekapitulasi Omzet
        </a>

        <p class="menu-label">Manajerial & Sistem</p>
        <a href="report.php" class="<?= basename($_SERVER['PHP_SELF']) == 'report.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice-dollar menu-icon text-success"></i> Pusat Laporan
        </a>
        <a href="backup.php" class="<?= basename($_SERVER['PHP_SELF']) == 'backup.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-server menu-icon text-success"></i> Backup & Restore
        </a>
    </div>

    <div class="main-content">
        <div class="header-top">
            <div class="d-flex align-items-center">
                <button class="mobile-toggle" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h5 class="fw-bold text-gray-800 mb-0 d-none d-sm-block"><i class="fa-solid fa-desktop me-2 text-primary"></i> Sistem Point of Sale (POS) Bioskop</h5>
                <h5 class="fw-bold text-gray-800 mb-0 d-block d-sm-none">POS Mobile</h5>
            </div>

            <div class="user-profile d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <span class="fw-bold d-block" style="font-size: 0.9rem;"><a href="https://wa.me/6281235156857" target="_blank" style="text-decoration: none; color: black;">Administrator</a></span>
                    <span class="text-primary fw-bold" style="font-size: 0.75rem;"><a href="https://wa.me/6281235156857" target="_blank" style="text-decoration: none;">Kelompok 6 - IF'25 B</a></span>
                </div>
                <a href="https://wa.me/6281235156857" target="_blank">
                    <img src="https://ui-avatars.com/api/?name=Kelompok+6&background=0284c7&color=fff&rounded=true&bold=true"
                        alt="Profile"
                        class="rounded-circle shadow-sm"
                        width="45"
                        style="cursor: pointer;">
                </a>
            </div>
        </div>

        <script>
            function toggleSidebar() {
                document.getElementById('mainSidebar').classList.toggle('show');
                document.getElementById('sidebarOverlay').classList.toggle('show');
            }
        </script>