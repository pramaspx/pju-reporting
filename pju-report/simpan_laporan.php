<?php
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama       = $_POST['nama_pelapor'];
    $no_hp      = $_POST['no_hp'];
    $latitude   = $_POST['latitude'];
    $longitude  = $_POST['longitude'];
    $keterangan = $_POST['keterangan'];

    // Proses Upload Foto
    $foto_name = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    $ext       = pathinfo($foto_name, PATHINFO_EXTENSION);
    $new_name  = "PJU_" . time() . "." . $ext;
    $target    = "uploads/" . $new_name;

    if (move_uploaded_file($tmp_name, $target)) {
        $query = "INSERT INTO laporan (nama_pelapor, no_hp, latitude, longitude, foto, keterangan) 
                  VALUES ('$nama', '$no_hp', '$latitude', '$longitude', '$new_name', '$keterangan')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Laporan berhasil dikirim!'); window.location='tracking.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal mengupload foto.'); window.location='index.php';</script>";
    }
}
?>