<?php
include 'koneksi.php'; // pastikan koneksi database tersedia

$id_pemesanan = $_POST['id_pemesanan'] ?? '';
$rating = $_POST['rating'] ?? '';
$review = $_POST['review'] ?? '';

// 🔒 Validasi tambahan
if (empty($_POST['rating'])) {
    die("Silakan pilih rating terlebih dahulu.");
}

if (strlen($_POST['review']) > 500) {
    die("Review terlalu panjang, maksimal 500 karakter.");
}

// Validasi sederhana
if (empty($id_pemesanan) || empty($rating) || empty($review)) {
    echo "❌ Gagal: Semua field harus diisi.";
    exit;
}

// Validasi bahwa id_pemesanan dan rating adalah angka
if (!is_numeric($id_pemesanan) || !is_numeric($rating)) {
    echo "❌ Gagal: ID Pemesanan dan Rating harus berupa angka.";
    exit;
}

$id_pemesanan = (int)$id_pemesanan;
$rating = (int)$rating;

// Insert ke tabel review dengan prepared statement
$sql = "INSERT INTO review (id_pemesanan, rating, review, tanggal) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("iis", $id_pemesanan, $rating, $review);
    if ($stmt->execute()) {
        echo "<script>alert('✅ Review berhasil dikirim!'); window.location.href = 'index.html';</script>";
    } else {
        echo "❌ Gagal menyimpan review: " . htmlspecialchars($stmt->error);
    }
    $stmt->close();
} else {
    echo "❌ Error prepare statement: " . htmlspecialchars($conn->error);
}

$conn->close();
?>