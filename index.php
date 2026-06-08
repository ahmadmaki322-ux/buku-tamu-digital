<?php
include 'koneksi.php';

$pesan = "";
if (isset($_POST['submit'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $instansi = mysqli_real_escape_string($koneksi, $_POST['instansi']);
    $tujuan   = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    
    // Mengambil tanggal dan waktu otomatis saat ini
    date_default_timezone_set('Asia/Jakarta');
    $tanggal  = date('Y-m-d');
    $waktu    = date('H:i:s');

    $query = "INSERT INTO buku_tamu (nama, instansi, tujuan, tanggal, waktu) 
              VALUES ('$nama', '$instansi', '$tujuan', '$tanggal', '$waktu')";

    if (mysqli_query($koneksi, $query)) {
        $pesan = "<div class='alert alert-success'>Data tamu berhasil disimpan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4>Buku Tamu Digital</h4>
                    <small>Silakan isi formulir kedatangan Anda</small>
                </div>
                <div class="card-body p-4">
                    <?php echo $pesan; ?>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" required placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="instansi" class="form-label">Instansi / Asal</label>
                            <input type="text" class="form-control" id="instansi" name="instansi" required placeholder="Nama Sekolah/Instansi/Pribadi">
                        </div>
                        <div class="mb-3">
                            <label for="tujuan" class="form-label">Tujuan Kedatangan</label>
                            <textarea class="form-control" id="tujuan" name="tujuan" rows="3" required placeholder="Contoh: Koordinasi Dinas, Menemui Kepala Sekolah"></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary">Simpan Kehadiran</button>
                            <a href="daftar_tamu.php" class="btn btn-outline-secondary">Lihat Daftar Tamu</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>