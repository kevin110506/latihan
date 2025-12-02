<?php
require_once 'config.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_mhs = mysqli_real_escape_string($conn, $_POST['nama_mhs']);
    $tgl_lahir = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // Cek apakah NIM sudah ada
    $cek_query = "SELECT nim FROM mahasiswa WHERE nim = '$nim'";
    $cek_result = mysqli_query($conn, $cek_query);
    
    if (mysqli_num_rows($cek_result) > 0) {
        $pesan = "<div class='alert alert-danger'>NIM sudah terdaftar!</div>";
    } else {
        // Insert data
        $sql = "INSERT INTO mahasiswa (nim, nama_mhs, tgl_lahir, alamat) 
                VALUES ('$nim', '$nama_mhs', '$tgl_lahir', '$alamat')";
        
        if (mysqli_query($conn, $sql)) {
            $pesan = "<div class='alert alert-success'>Data mahasiswa berhasil ditambahkan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center">Tambah Data Mahasiswa</h3>
                    </div>
                    <div class="card-body">
                        <?php echo $pesan; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim" 
                                       required maxlength="10" placeholder="Contoh: 20220001">
                            </div>
                            <div class="mb-3">
                                <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                                <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" 
                                       required placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" 
                                          rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                                <a href="daftar_mahasiswa.php" class="btn btn-secondary">Lihat Data</a>
                                <a href="index.html" class="btn btn-light">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>