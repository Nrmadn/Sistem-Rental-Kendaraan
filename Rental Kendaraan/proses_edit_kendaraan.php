<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id = $_POST['id_kendaraan'];
    $jenis = $_POST['jenis_kendaraan'];
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe'];
    $no_plat = $_POST['no_plat'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];
    $status = $_POST['status'];

    $foto_query = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_path = "uploads/" . $foto_name;

        // Simpan file baru
        move_uploaded_file($foto_tmp, $foto_path);

        // Tambah ke query update jika ada file baru
        $foto_query = ", foto='$foto_name'";
    }

    $update = "UPDATE kendaraan SET 
                jenis_kendaraan='$jenis', 
                merk='$merk', 
                tipe='$tipe', 
                no_plat='$no_plat', 
                harga='$harga', 
                warna='$warna', 
                status='$status'
                $foto_query
                WHERE id_kendaraan='$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin_kendaraan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Permintaan tidak valid.'); window.location='admin_kendaraan.php';</script>";
}
?>
