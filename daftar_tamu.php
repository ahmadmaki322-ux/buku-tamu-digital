<?php
include 'koneksi.php';

// Logika Pencarian
$keyword = "";
$query = "SELECT * FROM buku_tamu ORDER BY id DESC";

if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = "SELECT * FROM buku_tamu 
              WHERE nama LIKE '%$keyword%' OR instansi LIKE '%$keyword%' 
              ORDER BY id DESC";
}
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">Daftar Riwayat Tamu</h4>
            <a href="index.php" class="btn btn-sm btn-light">Formulir Baru</a>
        </div>
        <div class="card-body p-4">
            
            <form action="" method="POST" class="row g-3 mb-4 justify-content-end">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" value="<?php echo $keyword; ?>" placeholder="Cari nama atau instansi...">
                        <button class="btn btn-primary" type="submit" name="cari">Cari</button>
                        <?php if ($keyword != ""): ?>
                            <a href="daftar_tamu.php" class="btn btn-outline-danger">Reset</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Lengkap</th>
                            <th width="20%">Instansi</th>
                            <th width="30%">Tujuan Kedatangan</th>
                            <th width="10%">Tanggal</th>
                            <th width="10%">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Format tanggal Indonesia sederhana
                                $tgl_indo = date('d-m-Y', strtotime($row['tanggal']));
                                echo "<tr>";
                                echo "<td class='text-center'>{$no}</td>";
                                echo "<td><strong>{$row['nama']}</strong></td>";
                                echo "<td>{$row['instansi']}</td>";
                                echo "<td>{$row['tujuan']}</td>";
                                echo "<td class='text-center'>{$tgl_indo}</td>";
                                echo "<td class='text-center'>{$row['waktu']} WIB</td>";
                                echo "</tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted py-4'>Tidak ada data tamu ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>