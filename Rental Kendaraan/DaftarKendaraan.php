<?php
include 'koneksi.php';
$query = "SELECT * FROM kendaraan";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Kendaraan</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Optional: Bootstrap Icon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
    background: linear-gradient(135deg, #f5f7fa, #e2e6ea);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

h2 {
    text-align: center;
    color: #0d6efd;
    margin: 30px 0;
    font-weight: 700;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    padding: 30px;
    max-width: 1200px;
    margin: auto;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
    transition: transform 0.25s ease-in-out;
    background-color: #fff;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card:hover {
    transform: translateY(-5px);
}

.card img {
    object-fit: contain;
    width: 100%;
    height: 180px;
    border-radius: 10px;
    background: #f1f3f5;
    margin-bottom: 15px;
    padding: 10px;
}

.card h3 {
    font-size: 20px;
    margin-bottom: 15px;
    color: #212529;
    font-weight: 600;
    text-align: center;
}

.card p {
    margin: 4px 0;
    color: #495057;
    font-size: 14px;
    word-wrap: break-word;
}

.card .status {
    font-weight: bold;
    margin-top: 6px;
    text-align: center;
}

.card .status.tidak-tersedia {
    color: red;
}

.card .status.tersedia {
    color: green;
}

.btn {
    margin-top: 15px;
    font-size: 14px;
    padding: 10px 0;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.btn:hover:not(.disabled) {
    background-color: #0b5ed7;
    color: #fff;
}

.btn.disabled {
    pointer-events: none;
    background-color: #ced4da !important;
    color: #6c757d !important;
}
    </style>
</head>

<body>

    <h2>🚗 Daftar Kendaraan</h2>

    <div class="container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card p-3">
                <?php
                $foto = !empty($row['foto']) ? htmlspecialchars($row['foto']) : 'default.png';
                ?>
                <img src="images/<?= $foto ?>" alt="Gambar Kendaraan">

                <h3><?= htmlspecialchars($row['tipe']) ?></h3>

                <div class="row mt-3">
                    <div class="col-6">
                        <p><i class="bi bi-hash"></i> <strong>ID:</strong> <?= htmlspecialchars($row['id_kendaraan']) ?></p>
                        <p><i class="bi bi-building"></i> <strong>Merk:</strong> <?= htmlspecialchars($row['merk']) ?></p>
                        <p><i class="bi bi-card-text"></i> <strong>Plat:</strong> <?= htmlspecialchars($row['no_plat']) ?>
                        </p>
                    </div>
                    <div class="col-6">
                        <p><i class="bi bi-palette"></i> <strong>Warna:</strong> <?= htmlspecialchars($row['warna']) ?></p>
                        <p class="nowrap"><i class="bi bi-cash"></i> <strong>Harga:</strong> Rp<?= number_format($row['harga'], 0, ',', '.') ?></p>
                        <p class="status <?= $row['status'] === 'tersedia' ? 'tersedia' : 'tidak-tersedia' ?>">
                            <i class="bi bi-info-circle"></i> <strong>Status:</strong>
                            <?= htmlspecialchars($row['status']) ?>
                        </p>
                    </div>
                </div>

                <?php if ($row['status'] === 'tersedia'): ?>
                    <a class="btn btn-primary w-100" href="FormPelanggan.php?id_kendaraan=<?= $row['id_kendaraan'] ?>"><i class="bi bi-cart-plus"></i> Pesan Sekarang</a>
                <?php else: ?>
                    <span class="btn btn-secondary w-100 disabled">Tidak Tersedia</span>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</body>

</html>