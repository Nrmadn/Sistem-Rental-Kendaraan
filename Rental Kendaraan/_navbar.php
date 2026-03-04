<?php
// Pastikan sesi sudah dimulai sebelum mengakses $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['username'] ?? 'admin';
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_menu.php">
            🚗 RentalApp
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center" id="customNavbarLinks">
                <span class="nav-text-right">👋 Halo, <?= htmlspecialchars($username); ?></span>
                <a class="nav-link-right" href="admin_menu.php">🏠 Dashboard</a>
                <a class="nav-link-logout-right" href="logout.php">⎋ Logout</a>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Styling dasar navbar */
    #mainNavbar {
        background-color: #212529 !important; /* Warna latar belakang gelap */
        padding: 1rem 2rem !important; /* Padding vertikal dan horizontal */
        margin: 0 !important;
        border: none !important;
        border-radius: 0 !important; /* Memastikan sudut tajam */
        box-shadow: 0 2px 5px rgba(0,0,0,0.2) !important; /* Sedikit bayangan */
        z-index: 1030 !important;
        height: auto !important; /* Biarkan tinggi menyesuaikan konten */
        min-height: 60px; /* Tinggi minimum agar tidak terlalu kecil */
    }

    /* Styling brand (RentalApp) */
    #mainNavbar .navbar-brand {
        font-size: 1.8rem !important; /* Ukuran font lebih besar */
        font-weight: 700 !important; /* Lebih tebal */
        color: #ffffff !important;
        transition: color 0.3s ease;
        padding: 0 !important;
        line-height: 1.2 !important; /* Sesuaikan tinggi baris */
        display: flex; /* Untuk mensejajarkan ikon dan teks */
        align-items: center;
        gap: 8px; /* Jarak antara ikon dan teks */
    }

    #mainNavbar .navbar-brand:hover {
        color: #4caf50 !important; /* Warna hover hijau */
    }

    /* Kontainer untuk link kanan (menggantikan ul.navbar-nav) */
    #customNavbarLinks {
        /* ms-auto sudah diterapkan di HTML untuk mendorong ke kanan */
        /* d-flex align-items-center sudah diterapkan di HTML */
        height: 100% !important; /* Pastikan mengambil tinggi penuh dari navbar */
    }

    /* Styling untuk teks "Halo, admin" */
    #mainNavbar .nav-text-right {
        color: #e0e0e0 !important; /* Warna abu-abu terang */
        font-weight: 500 !important;
        white-space: nowrap !important; /* Mencegah teks wrap */
        font-size: 1.8rem !important; /* Font size yang lebih besar dan pas */
        padding: 0.5rem 1rem !important; /* Padding untuk spasi */
        display: flex !important; /* Untuk align vertikal */
        align-items: center !important;
        margin-right: 25px !important; /* Spasi antar item */
    }

    /* Styling untuk link Dashboard dan Register */
    #mainNavbar .nav-link-right {
        color: #e0e0e0 !important;
        font-weight: 500 !important;
        transition: color 0.3s ease, background-color 0.3s ease !important;
        text-decoration: none !important;
        padding: 0.5rem 1rem !important; /* Padding untuk area klik */
        border-radius: 0 !important;
        font-size: 1.8rem !important; /* Font size yang lebih besar dan pas */
        white-space: nowrap !important;
        display: flex !important;
        align-items: center !important;
        margin-right: 25px !important; /* Spasi antar item */
    }

    #mainNavbar .nav-link-right:hover {
        color: #ffffff !important;
        background-color: transparent !important;
        text-decoration: underline !important;
    }

    /* Styling untuk link Logout */
    #mainNavbar .nav-link-logout-right {
        color: #dc3545 !important;
        font-weight: 500 !important;
        transition: color 0.3s ease, background-color 0.3s ease !important;
        text-decoration: none !important;
        padding: 0.5rem 1rem !important;
        border-radius: 0 !important;
        font-size: 1.8rem !important; /* Font size yang lebih besar dan pas */
        white-space: nowrap !important;
        display: flex !important;
        align-items: center !important;
        /* Ini adalah item terakhir, jadi tidak perlu margin-right */
    }

    #mainNavbar .nav-link-logout-right:hover {
        color: #ffdddd !important;
        background-color: transparent !important;
        text-decoration: underline !important;
    }

    /* Styling Hamburger Menu (Toggler) */
    #mainNavbar .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.1) !important;
        padding: 0.25rem 0.75rem !important; /* Default Bootstrap padding */
        font-size: 1.25rem !important; /* Default Bootstrap font-size */
        line-height: 1 !important; /* Default Bootstrap line-height */
        border-radius: 0.25rem !important; /* Default Bootstrap border-radius */
    }

    #mainNavbar .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Responsiveness untuk tampilan mobile */
    @media (max-width: 991.98px) {
        #mainNavbar .navbar-collapse {
            background-color: #212529 !important;
            padding: 1rem !important;
            border-top: 1px solid rgba(255,255,255,0.1) !important;
            /* Pastikan kontainer link mengambil lebar penuh di mobile */
            width: 100%;
        }
        #customNavbarLinks {
            flex-direction: column !important; /* Menumpuk vertikal di mobile */
            align-items: flex-start !important; /* Sejajarkan ke kiri */
            width: 100% !important; /* Ambil lebar penuh */
        }
        #mainNavbar .nav-text-right,
        #mainNavbar .nav-link-right,
        #mainNavbar .nav-link-logout-right {
            width: 100% !important; /* Ambil lebar penuh */
            margin-right: 0 !important; /* Hapus margin horizontal di mobile */
            margin-bottom: 0.5rem !important; /* Spasi vertikal antar item */
            padding: 0.5rem 1rem !important; /* Padding di mobile */
            box-sizing: border-box !important;
        }
        #mainNavbar .nav-link-logout-right {
            margin-bottom: 0 !important; /* Item terakhir tidak perlu margin bawah */
        }
        /* Tambahkan background saat hover di mobile (jika diinginkan) */
        #mainNavbar .nav-link-right:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            text-decoration: none !important;
        }
        #mainNavbar .nav-link-logout-right:hover {
            background-color: rgba(220, 53, 69, 0.2) !important;
            text-decoration: none !important;
        }
    }
</style>