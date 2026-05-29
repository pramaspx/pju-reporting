<?php 
include '../config/database.php'; 

// Hitung data untuk grafik
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM laporan WHERE status='Menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM laporan WHERE status='Diproses'"));
$selesai  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM laporan WHERE status='Selesai'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin PJU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Panel Admin PJU</span>
    </div>
</nav>

<div class="container">
    <div class="row mb-5 justify-content-center">
        <div class="col-md-6 bg-white p-4 rounded shadow-sm">
            <h5 class="text-center mb-3">Grafik Status Pelaporan</h5>
            <canvas id="chartLaporan" style="max-height: 250px;"></canvas>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white"><strong>Kelola Laporan Masuk</strong></div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Pelapor</th>
                        <th>Keterangan</th>
                        <th>Aksi / Update Tracking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM laporan ORDER BY id DESC");
                    while($row = mysqli_fetch_array($q)) {
                    ?>
                    <tr>
                        <td><?= $row['nama_pelapor'] ?><br><small class="text-muted"><?= $row['no_hp'] ?></small></td>
                        <td><?= $row['keterangan'] ?></td>
                        <td>
                            <form action="update_status.php" method="POST" class="row g-2">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <div class="col-auto">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':'' ?>>Menunggu</option>
                                        <option value="Diproses" <?= $row['status']=='Diproses'?'selected':'' ?>>Diproses</option>
                                        <option value="Selesai" <?= $row['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <input type="text" name="nama_teknisi" class="form-control form-control-sm" placeholder="Nama Teknisi" value="<?= $row['nama_teknisi'] ?>">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-success">Update</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('chartLaporan').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Menunggu', 'Diproses', 'Selesai'],
        datasets: [{
            data: [<?= $menunggu ?>, <?= $diproses ?>, <?= $selesai ?>],
            backgroundColor: ['#ffc107', '#0d6efd', '#198754']
        }]
    }
});
</script>
</body>
</html>