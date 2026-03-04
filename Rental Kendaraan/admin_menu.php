<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg,rgb(213, 210, 208),rgb(220, 218, 216));
            font-family: 'Segoe UI', sans-serif;
            animation: fadeSlide 0.6s ease-in-out;
        }

        .container {
            margin-top: 60px;
            text-align: center;
        }

        h1 {
            font-weight: bold;
            color: #222;
            margin-bottom: 40px;
        }

        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 8px 18px rgba(67, 65, 171, 0.12);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-body {
            padding: 35px 20px;
        }

        .btn-menu {
            width: 100%;
            padding: 18px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.3s;
        }

        .bg-pesanan {
            background-color: #2563eb;
            color: white;
        }

        .bg-pengembalian {
            background-color: #059669;
            color: white;
        }

        .bg-pelanggan {
            background-color: #ca8a04;
            color: white;
        }

        .bg-kendaraan {
            background-color: #9333ea;
            color: white;
        }

        .bg-transaksi {
            background-color: #0d9488;
            color: white;
        }

        .bg-bayar {
            background-color: #7c3aed;
            color: white;
        }

        .bg-review {
            background-color: #f97316;
            color: white;
        }

        .btn-menu:hover {
            filter: brightness(1.1);
        }

        .logout-link {
            display: inline-block;
            margin-top: 30px;
            font-weight: 600;
            color: #e53935;
            text-decoration: none;
            transition: color 0.3s;
        }

        .logout-link:hover {
            color: #b71c1c;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .btn-menu {
                font-size: 16px;
                padding: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>👤Dashboard Admin</h1>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="admin_orders.php" class="btn btn-menu bg-pesanan">
                            <i class="bi bi-journal-text"></i> Data Pemesanan
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="input_transaksi.php" class="btn btn-menu bg-bayar">
                            <i class="bi bi-cash-coin"></i> Proses Pembayaran
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="pengembalian.php" class="btn btn-menu bg-pengembalian">
                            <i class="bi bi-arrow-repeat"></i> Data Pengembalian
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="admin_kendaraan.php" class="btn btn-menu bg-kendaraan">
                            <i class="bi bi-car-front-fill"></i> Data Kendaraan
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="admin_transaksi.php" class="btn btn-menu bg-transaksi">
                            <i class="bi bi-file-earmark-bar-graph-fill"></i> Data Transaksi
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <a href="admin_pelanggan.php" class="btn btn-menu bg-pelanggan">
                            <i class="bi bi-people"></i> Data Pelanggan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="my-4 text-center">
            <div class="card d-inline-block shadow-sm">
                <div class="card-body">
                    <a href="admin_reviews.php" class="btn btn-menu bg-review">
                        <i class="bi bi-chat-square-heart-fill"></i> Data Reviews
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="logout.php" class="logout-link">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</body>

</html>