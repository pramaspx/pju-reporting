<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaporan PJU Mati</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light" onload="getLocation()">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Sistem Pelaporan PJU Mati</h4>
                </div>
                <div class="card-body">
                    <form action="simpan_laporan.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nama Pelapor</label>
                            <input type="text" name="nama_pelapor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Lampu PJU (Gunakan Kamera)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" capture="environment" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">

                        <div class="alert alert-info text-center" id="gps-status">
                            Mencari lokasi GPS otomatis...
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="btn-submit" disabled>Kirim Laporan</button>
                    </form>
                    <hr>
                    <a href="tracking.php" class="btn btn-outline-secondary w-100">Cek Status Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        document.getElementById("gps-status").innerHTML = "Geolocation tidak didukung browser ini.";
    }
}

function showPosition(position) {
    document.getElementById("latitude").value = position.coords.latitude;
    document.getElementById("longitude").value = position.coords.longitude;
    document.getElementById("gps-status").className = "alert alert-success text-center";
    document.getElementById("gps-status").innerHTML = "Lokasi GPS Berhasil Terkunci!";
    document.getElementById("btn-submit").disabled = false;
}

function showError(error) {
    document.getElementById("gps-status").className = "alert alert-danger text-center";
    document.getElementById("gps-status").innerHTML = "Gagal mendapatkan lokasi. Izinkan akses GPS Anda.";
}
</script>
</body>
</html>