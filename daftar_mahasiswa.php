<?php
require_once 'config.php';

// Query untuk mengambil data
$sql = "SELECT * FROM mahasiswa ORDER BY nim";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }
        .action-buttons {
            min-width: 120px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">
                        <i class="fas fa-users me-2"></i>Daftar Mahasiswa
                    </h2>
                    <div>
                        <a href="tambah_mahasiswa.php" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>Tambah Data
                        </a>
                        <a href="index.html" class="btn btn-light">Kembali</a>
                    </div>
                </div>
                
                <?php
                if (mysqli_num_rows($result) > 0) {
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Format tanggal untuk ditampilkan
                                $tgl_lahir_formatted = date("d-m-Y", strtotime($row['tgl_lahir']));
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo $row['nim']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_mhs']); ?></td>
                                <td class="text-center"><?php echo $tgl_lahir_formatted; ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td class="text-center action-buttons">
                                    <div class="btn-group" role="group">
                                        <!-- Tombol untuk update (akan dibuat di modul 7) -->
                                        <a href="edit_mahasiswa.php?nim=<?php echo $row['nim']; ?>" 
                                           class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- Tombol untuk hapus (akan dibuat di modul 7) -->
                                        <a href="hapus_mahasiswa.php?nim=<?php echo $row['nim']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
                } else {
                    echo '<div class="alert alert-info text-center">Belum ada data mahasiswa.</div>';
                }
                
                // Tampilkan jumlah data
                $total = mysqli_num_rows($result);
                echo "<div class='alert alert-secondary'>Total data: <strong>$total</strong> mahasiswa</div>";
                
                // Tutup koneksi
                mysqli_close($conn);
                ?>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>