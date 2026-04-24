<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - AlatTools</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #7f8c8d;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --info: #1abc9c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --sidebar: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: var(--sidebar);
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 5px 0 15px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px 25px;
            background: #1a252f;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .sidebar-header h1 i {
            color: var(--primary);
        }

        .sidebar-header p {
            font-size: 14px;
            opacity: 0.8;
            color: #ecf0f1;
        }

        .user-info {
            padding: 25px;
            text-align: center;
            background: rgba(255,255,255,0.1);
            margin: 25px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .user-info h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: white;
        }

        .user-role {
            display: inline-block;
            padding: 6px 18px;
            background: var(--primary);
            color: white;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-menu ul {
            list-style: none;
        }

        .nav-item {
            margin: 5px 20px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 16px 25px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 16px;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background: rgba(52, 152, 219, 0.2);
            color: white;
            transform: translateX(5px);
            border-left: 3px solid var(--primary);
        }

        .nav-link.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
            transform: translateX(5px);
            border-left: 3px solid white;
        }

        .nav-link i {
            width: 25px;
            font-size: 18px;
            margin-right: 15px;
            text-align: center;
        }

        .logout-section {
            margin-top: 30px;
            padding: 0 20px;
        }

        .logout-btn {
            width: 100%;
            background: var(--danger);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.2);
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            background: rgba(255,255,255,0.95);
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 25px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-section h1 {
            font-size: 24px;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .welcome-section p {
            color: var(--secondary);
            font-size: 15px;
        }

        .welcome-section strong {
            color: var(--primary);
            text-transform: capitalize;
        }

        .datetime-info {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .weather {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--light);
            padding: 10px 20px;
            border-radius: 30px;
            color: var(--dark);
            font-weight: 500;
        }

        .weather i {
            color: var(--primary);
            font-size: 18px;
        }

        .current-datetime {
            font-size: 15px;
            color: var(--dark);
            font-weight: 500;
        }

        /* DASHBOARD CARDS */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            border-top: 5px solid var(--primary);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }

        .card:nth-child(2) {
            border-top-color: var(--success);
        }

        .card:nth-child(3) {
            border-top-color: var(--warning);
        }

        .card:nth-child(4) {
            border-top-color: var(--info);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }

        .card:nth-child(2)::before {
            background: linear-gradient(90deg, var(--success), transparent);
        }

        .card:nth-child(3)::before {
            background: linear-gradient(90deg, var(--warning), transparent);
        }

        .card:nth-child(4)::before {
            background: linear-gradient(90deg, var(--info), transparent);
        }

        .card-title {
            font-size: 14px;
            color: var(--secondary);
            margin-bottom: 15px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .card-value {
            font-size: 48px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
            line-height: 1;
        }

        .card-desc {
            font-size: 14px;
            color: var(--secondary);
            margin-top: 10px;
        }

        .card-icon {
            position: absolute;
            bottom: 20px;
            right: 25px;
            font-size: 70px;
            opacity: 0.1;
            color: var(--dark);
        }

        /* WELCOME PANEL */
        .welcome-panel {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 50px;
            border-radius: 25px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(52, 152, 219, 0.25);
        }

        .welcome-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .welcome-panel::after {
            content: '';
            position: absolute;
            bottom: -30%;
            right: 5%;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .welcome-panel h2 {
            font-size: 42px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .welcome-panel p {
            font-size: 18px;
            opacity: 0.95;
            line-height: 1.8;
            position: relative;
            z-index: 1;
            max-width: 700px;
        }

        /* RECENT ACTIVITY */
        .recent-activity {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 22px;
            color: var(--dark);
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-title i {
            color: var(--primary);
            font-size: 24px;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 22px 0;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: var(--light);
            border-radius: 12px;
            padding-left: 15px;
            padding-right: 15px;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: white;
            font-size: 22px;
            flex-shrink: 0;
        }

        .icon-user {
            background: var(--success);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }

        .icon-alat {
            background: var(--primary);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .icon-pinjam {
            background: var(--warning);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }

        .icon-kembali {
            background: var(--info);
            box-shadow: 0 5px 15px rgba(26, 188, 156, 0.3);
        }

        .activity-content h4 {
            font-size: 17px;
            margin-bottom: 6px;
            color: var(--dark);
        }

        .activity-content p {
            font-size: 14px;
            color: var(--secondary);
        }

        .activity-time {
            margin-left: auto;
            font-size: 13px;
            color: var(--dark);
            background: var(--light);
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 500;
            white-space: nowrap;
        }

        /* BOTTOM STATS */
        .bottom-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-small {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-small:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .stat-small h4 {
            font-size: 13px;
            color: var(--secondary);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-small .value {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        /* FOOTER */
        .footer {
            margin-top: 50px;
            text-align: center;
            color: var(--secondary);
            font-size: 14px;
            padding: 20px;
            border-top: 1px solid #eee;
        }

        .footer i {
            color: var(--primary);
            margin: 0 5px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar:hover {
                width: 280px;
            }
            
            .sidebar-header h1 span,
            .sidebar-header p,
            .nav-link span,
            .user-info,
            .logout-btn span {
                display: none;
            }
            
            .sidebar:hover .sidebar-header h1 span,
            .sidebar:hover .sidebar-header p,
            .sidebar:hover .nav-link span,
            .sidebar:hover .user-info,
            .sidebar:hover .logout-btn span {
                display: block;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .sidebar:hover ~ .main-content {
                margin-left: 280px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .topbar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .datetime-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .welcome-panel {
                padding: 30px;
            }
            
            .welcome-panel h2 {
                font-size: 32px;
            }
        }

        /* ANIMATIONS */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h1><i class="fas fa-toolbox"></i> <span>AlatTools</span></h1>
            <p>Sistem Peminjaman</p>
        </div>
        
        <div class="user-info">
            <h2>Halo, Admin!</h2>
            <span class="user-role">Role: admin</span>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li class="nav-item">
                    <a href="admin-dashboard.php" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-users.php" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-alat.php" class="nav-link">
                        <i class="fas fa-tools"></i>
                        <span>Daftar Alat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-kategori.php" class="nav-link">
                        <i class="fas fa-tags"></i>
                        <span>Kategori Alat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-peminjaman.php" class="nav-link">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Data Peminjaman</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-pengembalian.php" class="nav-link">
                        <i class="fas fa-undo-alt"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-log.php" class="nav-link">
                        <i class="fas fa-history"></i>
                        <span>Log Aktifitas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin-laporan.php" class="nav-link">
                        <i class="fas fa-file-alt"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="logout-section">
            <button class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOPBAR -->
        <div class="topbar fade-in-up">
            <div class="welcome-section">
                <h1>Halo, Admin!</h1>
                <p>Role: <strong>admin</strong> • Selamat datang di dashboard admin</p>
            </div>
            
            <div class="datetime-info">
                <div class="weather">
                    <i class="fas fa-cloud"></i>
                    <span>26°C Berawan</span>
                </div>
                <div class="current-datetime" id="current-datetime"></div>
            </div>
        </div>

        <!-- DASHBOARD CARDS -->
        <div class="dashboard-cards">
            <div class="card fade-in-up" style="animation-delay: 0.1s">
                <div class="card-title">PEMINJAMAN AKTIF</div>
                <div class="card-value">0</div>
                <div class="card-desc">Peminjaman sedang berjalan</div>
                <div class="card-icon"><i class="fas fa-clipboard-check"></i></div>
            </div>
            
            <div class="card fade-in-up" style="animation-delay: 0.2s">
                <div class="card-title">ALAT TERSEDIA</div>
                <div class="card-value">150+</div>
                <div class="card-desc">Total alat dalam sistem</div>
                <div class="card-icon"><i class="fas fa-tools"></i></div>
            </div>
            
            <div class="card fade-in-up" style="animation-delay: 0.3s">
                <div class="card-title">PERMINTAAN PENDING</div>
                <div class="card-value">0</div>
                <div class="card-desc">Menunggu persetujuan</div>
                <div class="card-icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
            
            <div class="card fade-in-up" style="animation-delay: 0.4s">
                <div class="card-title">PENGGUNA AKTIF</div>
                <div class="card-value">24</div>
                <div class="card-desc">Total pengguna terdaftar</div>
                <div class="card-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer fade-in-up" style="animation-delay: 1.1s">
            <p><i class="fas fa-copyright"></i> 2026 UKK PPLG - Perpustakaan <i class="fas fa-wrench"></i> Versi 1.0</p>
        </div>
    </div>

    <script>
        // Update waktu real-time
        function updateDateTime() {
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
            
            document.getElementById('current-datetime').textContent = 
                now.toLocaleDateString('id-ID', options);
        }
        
        // Update setiap detik
        setInterval(updateDateTime, 1000);
        
        // Jalankan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            
            // Animasi untuk card
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
            
            // Sidebar toggle untuk mobile
            const sidebarToggle = document.querySelector('.menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                });
            }
            
            // Logout button
            const logoutBtn = document.querySelector('.logout-btn');
            logoutBtn.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin logout?')) {
                    window.location.href = 'login.php';
                }
            });
            
            // Nav link active state
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
            
            // Simulasi data real-time
            function updateStats() {
                // Ini adalah contoh untuk update statistik secara real-time
                // Dalam implementasi nyata, data akan diambil dari API
                const peminjamanAktif = document.querySelectorAll('.card-value')[0];
                const permintaanPending = document.querySelectorAll('.card-value')[2];
                
                // Simulasi perubahan data
                setTimeout(() => {
                    peminjamanAktif.textContent = '2';
                    permintaanPending.textContent = '3';
                }, 5000);
            }
            
            updateStats();
        });
    </script>
</body>
</html>