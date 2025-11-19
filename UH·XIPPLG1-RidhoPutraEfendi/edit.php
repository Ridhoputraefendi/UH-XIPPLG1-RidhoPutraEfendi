<?php include 'koneksi.php'; ?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .btn-submit {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Dosen</h4>
        </div>

        <div class="card-body p-4">
            <?php
            // Cek jika NIDN ada
            if (!isset($_GET['nidn'])) {
                echo '<div class="alert alert-danger">Error: NIDN tidak ditemukan!</div>';
                echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
                exit;
            }

            $nidn = $_GET['nidn'];
            
            // Query data dosen - PERBAIKI NAMA TABEL
            $query = mysqli_query($koneksi, "SELECT * FROM tbl_ridhoputraefendi WHERE nidn='$nidn'");
            
            if (!$query) {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($koneksi) . '</div>';
                echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
                exit;
            }

            $data = mysqli_fetch_assoc($query);
            
            if (!$data) {
                echo '<div class="alert alert-danger">Data dosen tidak ditemukan!</div>';
                echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
                exit;
            }

            // Proses update data
            if(isset($_POST['update'])){
                $nama = $_POST['nama_dosen'];
                $tgl = $_POST['tgl_mulai_tugas'];
                $pendidikan = $_POST['jenjang_pendidikan'];
                $bidang = $_POST['bidang_keilmuan'];
                $foto_baru = $data['foto_dosen']; // default pakai foto lama

                // Cek apakah ada foto baru
                if($_FILES['foto_dosen']['name'] != ""){
                    $foto_baru = $_FILES['foto_dosen']['name'];
                    $tmp = $_FILES['foto_dosen']['tmp_name'];
                    
                    // Buat folder uploads jika belum ada
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    
                    move_uploaded_file($tmp, "uploads/" . $foto_baru);
                }

                $update_query = mysqli_query($koneksi, "UPDATE tbl_ridhoputraefendi SET 
                    nama_dosen='$nama',
                    tgl_mulai_tugas='$tgl',
                    jenjang_pendidikan='$pendidikan',
                    bidang_keilmuan='$bidang',
                    foto_dosen='$foto_baru'
                    WHERE nidn='$nidn'
                ");

                if ($update_query) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Sukses!</strong> Data dosen berhasil diperbarui.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                    echo '<script>setTimeout(function(){ window.location="index.php"; }, 2000);</script>';
                    
                    // Refresh data
                    $query = mysqli_query($koneksi, "SELECT * FROM tbl_ridhoputraefendi WHERE nidn='$nidn'");
                    $data = mysqli_fetch_assoc($query);
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-x-circle me-2"></i>
                            <strong>Error!</strong> Gagal memperbarui data: ' . mysqli_error($koneksi) . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                }
            }
            ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-id-card me-2"></i>NIDN</label>
                        <input type="text" name="nidn" value="<?= htmlspecialchars($data['nidn']) ?>" class="form-control form-control-lg" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-mortarboard me-2"></i>Jenjang Pendidikan</label>
                        <select name="jenjang_pendidikan" class="form-select form-select-lg">
                            <option value="S2" <?= ($data['jenjang_pendidikan']=="S2") ? "selected" : "" ?>>S2 - Magister</option>
                            <option value="S3" <?= ($data['jenjang_pendidikan']=="S3") ? "selected" : "" ?>>S3 - Doktor</option>
                            <option value="Profesor" <?= ($data['jenjang_pendidikan']=="Profesor") ? "selected" : "" ?>>Profesor</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-person me-2"></i>Nama Dosen</label>
                    <input type="text" name="nama_dosen" value="<?= htmlspecialchars($data['nama_dosen']) ?>" class="form-control form-control-lg" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-calendar-date me-2"></i>Tanggal Mulai Tugas</label>
                        <input type="date" name="tgl_mulai_tugas" value="<?= $data['tgl_mulai_tugas'] ?>" class="form-control form-control-lg">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-tools me-2"></i>Bidang Keilmuan</label>
                        <input type="text" name="bidang_keilmuan" value="<?= htmlspecialchars($data['bidang_keilmuan']) ?>" class="form-control form-control-lg">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-image me-2"></i>Foto Lama</label><br>
                    <?php if (!empty($data['foto_dosen'])): ?>
                        <img src="uploads/<?= $data['foto_dosen'] ?>" width="120" class="rounded shadow-sm mb-2 border">
                    <?php else: ?>
                        <div class="text-muted mb-2">Tidak ada foto</div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-camera me-2"></i>Ganti Foto (opsional)</label>
                    <input type="file" name="foto_dosen" class="form-control form-control-lg" accept="image/*">
                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="index.php" class="btn btn-secondary btn-lg me-md-2">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" name="update" class="btn btn-submit btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>