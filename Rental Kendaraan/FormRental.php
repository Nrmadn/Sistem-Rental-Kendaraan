<?php
$id_pelanggan = $_GET['id_pelanggan'] ?? '';
$id_kendaraan = isset($_GET['id_kendaraan']) ? $_GET['id_kendaraan'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pemesanan Kendaraan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 40px;
            background: linear-gradient(120deg, #e0f7fa, #f1f8e9);
        }

        .breadcrumb {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #009688;
            text-decoration: none;
        }

        .section-title h1 {
            font-size: 36px;
            color: #00695c;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #333;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .form-container {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .form-card {
            flex: 2;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 150, 136, 0.1);
            padding: 30px;
            animation: slideIn 0.8s ease;
        }

        .form-card h2 {
            text-align: center;
            color: #00796b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 5px;
            color: #00796b;
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #b2dfdb;
            border-radius: 10px;
            background: #f9f9f9;
            font-size: 16px;
            transition: border 0.3s, box-shadow 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #00796b;
            box-shadow: 0 0 8px rgba(0, 150, 136, 0.3);
            outline: none;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            margin-top: 20px;
            background: linear-gradient(135deg, #009688, #4db6ac);
            border: none;
            color: white;
            font-size: 18px;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #4db6ac, #009688);
            transform: scale(1.02);
        }

        .side-info {
            flex: 1;
            background: #e0f2f1;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .side-info h3 {
            color: #004d40;
            margin-bottom: 10px;
        }

        .side-info p {
            margin: 8px 0;
            color: #333;
        }

        .store-logos img {
            height: 40px;
            margin: 10px 10px 0 0;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="breadcrumb">
        <a href="index.html">🏠 Beranda</a> &gt; <span>Pemesanan Kendaraan</span>
    </div>

    <div class="section-title">
        <h1>🚗 Pemesanan Kendaraan</h1>
        <p>Silakan isi data berikut untuk melanjutkan proses pemesanan kendaraan.</p>
    </div>

    <div class="form-container">
        <div class="form-card">
            <form action="simpan_pemesanan.php" method="POST">
                <h2>Form Pemesanan</h2>

                <!-- Kolom ID Pelanggan yang diisi otomatis -->
                <label>👤 ID Pelanggan</label>
                <input type="text" name="id_pelanggan" value="<?= htmlspecialchars($id_pelanggan) ?>" readonly required>

                <label>🚗 ID Kendaraan</label>
                <?php if (!empty($id_kendaraan)): ?>
                    <input type="number" name="id_kendaraan" value="<?= $id_kendaraan ?>" readonly required>
                <?php else: ?>
                    <input type="number" name="id_kendaraan" required>
                <?php endif; ?>

                <!-- Kolom Tanggal Sewa -->
                <label>📅 Tanggal Sewa</label>
                <input type="date" name="tgl_sewa" required>

                <!-- Kolom Tanggal Selesai -->
                <label>📅 Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" required>

                <input type="submit" value="Kirim Pemesanan">
            </form>
        </div>

        <div class="side-info">
            <h3>📱 Akses Mudah Lewat Website</h3>
            <p>Pesan layanan kapan saja dan dimana saja langsung melalui website kami.</p>

            <h3>📞 Bantuan Pelanggan</h3>
            <p><strong>Telp:</strong> +62 812-5269-6114</p>
            <p><strong>Email:</strong> nirmadiana307@gmail.com</p>
        </div>
    </div>

</body>

</html>