<?php
include 'koneksi.php';

$id_kendaraan = isset($_GET['id_kendaraan']) ? $_GET['id_kendaraan'] : null;
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Pelanggan</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #e3f2fd;
      margin: 0;
      padding: 40px;
    }

    .breadcrumb {
      font-size: 14px;
      margin-bottom: 20px;
      color: #555;
    }

    .breadcrumb a {
      color: #1a237e;
      text-decoration: none;
    }

    .breadcrumb span {
      color: #333;
    }

    .section-title h1 {
      color: #1a237e;
      font-size: 36px;
      margin-bottom: 5px;
    }

    .section-title p {
      color: #333;
      font-size: 16px;
      margin-bottom: 30px;
    }

    .form-container {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
      align-items: center;
    }

    .form-box {
      flex: 1.2;
      background: linear-gradient(145deg, #ffffff, #e8eaf6);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
      animation: slideIn 1s ease-out;
    }

    .form-box h2 {
      text-align: center;
      color: #1a237e;
      margin-bottom: 25px;
      text-transform: uppercase;
    }

    label {
      font-size: 16px;
      color: #1a237e;
      margin-bottom: 8px;
      display: block;
      font-weight: bold;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #c5cae9;
      border-radius: 10px;
      font-size: 16px;
      margin-bottom: 20px;
      background-color: #f3f4f6;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus {
      border-color: #1a237e;
      box-shadow: 0 0 8px rgba(26, 35, 126, 0.5);
      outline: none;
    }

    input[type="submit"] {
      background: linear-gradient(145deg, #3f51b5, #2196f3);
      color: #fff;
      padding: 15px;
      border: none;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      width: 100%;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    input[type="submit"]:hover {
      background: linear-gradient(145deg, #2196f3, #3f51b5);
      transform: translateY(-2px);
    }

    .image-box {
      flex: 0.8;
      text-align: center;
      animation: fadeIn 1.5s ease;
    }

    .image-box img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes fadeIn {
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
    <a href="index.html">🏠 Beranda</a> &gt; <span>🧾 Form Pelanggan</span>
  </div>

  <div class="section-title">
    <h1>👤 Daftarkan Diri Anda</h1>
    <p>📋 Isi data di bawah ini untuk bergabung dengan layanan keren kami!</p>
  </div>

  <div class="form-container">
    <!-- Form Area -->
    <div class="form-box">
      <form action="simpan_pelanggan.php" method="POST">
      <input type="hidden" name="id_kendaraan" value="<?= $id_kendaraan ?>">
        <h2>📄 Data Pelanggan</h2>

        <label>👥 Nama:</label>
        <input type="text" name="nama" required>

        <label>🏡 Alamat:</label>
        <input type="text" name="alamat" required>

        <label>📧 Email:</label>
        <input type="email" name="email" required>

       <label>📱 No HP:</label>
        <input type="text" pattern="[0-9]{10,13}" name="no_hp" required>

        <input type="submit" value="Daftar Sekarang">
      </form>
    </div>

    <!-- Image Area -->
    <div class="image-box">
      <img src="images/FormPelanggan.jpeg">
      <p style="margin-top: 15px; color:#333;">😊 Bergabunglah bersama ribuan pelanggan lainnya.</p>
    </div>
  </div>

</body>

</html>
