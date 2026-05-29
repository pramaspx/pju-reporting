<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tracking Pelaporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-center">Status Perbaikan PJU</h3>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali Buat Laporan</a>
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Tgl Lapor</th>
                    <th>Pelapor</th>
                    <th>Foto</th>
                    <th>Lokasi (Maps)</th>
                    <th>Status</th>
                    <th>Teknisi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM laporan ORDER BY id DESC");
                while($row = mysqli_fetch_array($q)) {
                    $badge = "bg-warning";
                    if($row['status'] == 'Diproses') $badge = "bg-primary";
                    if($row['status'] == 'Selesai') $badge = "bg-success";
                ?>
                <tr>
                    <td><?= $row['tgl_lapor'] ?></td>
                    <td><?= $row['nama_pelapor'] ?></td>
                    <td><img src="uploads/<?= $row['foto'] ?>" width="80"></td>
                    <td>
                        <a href="https://www.google.com/maps?q=<?= $row['latitude'] ?>,<?= $row['longitude'] ?>" target="_blank" class="btn btn-sm btn-info text-white">Buka Maps</a>
                    </td>
                    <td><span class="badge <?= $badge ?>"><?= $row['status'] ?></span></td>
                    <td><strong><?= $row['nama_teknisi'] ?></strong></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>