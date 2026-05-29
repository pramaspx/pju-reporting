<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id      = $_POST['id'];
    $status  = $_POST['status'];
    $teknisi = $_POST['nama_teknisi'];

    $query = "UPDATE laporan SET status='$status', nama_teknisi='$teknisi' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>