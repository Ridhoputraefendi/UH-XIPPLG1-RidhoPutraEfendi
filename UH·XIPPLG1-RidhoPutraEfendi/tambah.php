<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Data Dosen</h4>
        </div>
        <div class="card-body">

            <?php
            // Proses simpan data
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                $nidn = $_POST['nidn'];
                $nama_dosen = $_POST['nama_dosen'];
                $jenjang_pendidikan = $_POST['jenjang_pendidikan'];
                $tgl_mulai_tugas = $_POST['tgl_mulai_tugas'] ?? '';
                $bidang_keilmuan = $_POST['bidang_keilmuan'] ?? '';

                // Validasi form
                if (empty($nidn) || empty($nama_dosen) || empty($jenjang_pendidikan)) {
                    echo '<div class="alert alert-warning">NIDN, Nama Dosen, dan Pendidikan wajib diisi.</div>';
                } else {

                    // Cek NIDN sudah ada atau belum
                    $cek_nidn = mysqli_query($koneksi, "SELECT * FROM tbl_ridhoputraefendi WHERE nidn = '$nidn'");
                    
                    if (mysqli_num_rows($cek_nidn) > 0) {
                        echo '<div class="alert alert-danger">NIDN sudah terdaftar.</div>';
                    } else {

                        // ========================
                        // PROSES UPLOAD FILE FOTO
                        // ========================
                        $foto = '';
                        if (!empty($_FILES['foto_dosen']['name'])) {

                            $namaFile = $_FILES['foto_dosen']['name'];
                            $tmpFile   = $_FILES['foto_dosen']['tmp_name'];
                            $folder    = 'uploads/';

                            // Buat folder jika belum ada
                            if (!is_dir($folder)) {
                                mkdir($folder, 0777, true);
                            }

                            // Bikin nama unik untuk file
                            $namaBaru = uniqid() . "_" . $namaFile;

                            // Upload file
                            if (move_uploaded_file($tmpFile, $folder . $namaBaru)) {
                                $foto = $namaBaru;
                            }
                        }

                        // ========================
                        // SIMPAN DATA KE DATABASE
                        // ========================
                        $query = mysqli_query($koneksi, 
                            "INSERT INTO tbl_ridhoputraefendi 
                            (nidn, nama_dosen, tgl_mulai_tugas, jenjang_pendidikan, bidang_keilmuan, foto_dosen) 
                            VALUES 
                            ('$nidn', '$nama_dosen', '$tgl_mulai_tugas', '$jenjang_pendidikan', '$bidang_keilmuan', '$foto')"
                        );

                        if ($query) {
                            echo '<div class="alert alert-success">Data dosen berhasil ditambahkan.</div>';
                            $_POST = array(); // reset form
                        } else {
                            echo '<div class="alert alert-danger">Gagal menambah data: ' . mysqli_error($koneksi) . '</div>';
                        }
                    }
                }
            }
            ?>

            <!-- FORM TAMBAH DATA -->
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nidn" class="form-label">NIDN</label>
                        <input type="text" class="form-control" id="nidn" name="nidn" 
                               placeholder="Masukkan NIDN" maxlength="10"
                               value="<?= isset($_POST['nidn']) ? $_POST['nidn'] : '' ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jenjang_pendidikan" class="form-label">Jenjang Pendidikan</label>
                        <select class="form-select" id="jenjang_pendidikan" name="jenjang_pendidikan" required>
                            <option value="">Pilih Jenjang</option>
                            <option value="S2" <?= (isset($_POST['jenjang_pendidikan']) && $_POST['jenjang_pendidikan'] == 'S2') ? 'selected' : '' ?>>S2 - Magister</option>
                            <option value="S3" <?= (isset($_POST['jenjang_pendidikan']) && $_POST['jenjang_pendidikan'] == 'S3') ? 'selected' : '' ?>>S3 - Doktor</option>
                            <option value="Profesor" <?= (isset($_POST['jenjang_pendidikan']) && $_POST['jenjang_pendidikan'] == 'Profesor') ? 'selected' : '' ?>>Profesor</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama_dosen" class="form-label">Nama Dosen</label>
                    <input type="text" class="form-control" id="nama_dosen" name="nama_dosen" 
                           placeholder="Masukkan nama lengkap dosen" 
                           value="<?= isset($_POST['nama_dosen']) ? $_POST['nama_dosen'] : '' ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tgl_mulai_tugas" class="form-label">Tanggal Mulai Tugas</label>
                        <input type="date" class="form-control" id="tgl_mulai_tugas" name="tgl_mulai_tugas" 
                               value="<?= isset($_POST['tgl_mulai_tugas']) ? $_POST['tgl_mulai_tugas'] : '' ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="bidang_keilmuan" class="form-label">Bidang Keilmuan</label>
                        <input type="text" class="form-control" id="bidang_keilmuan" name="bidang_keilmuan" 
                               placeholder="Contoh: Teknik Informatika" 
                               value="<?= isset($_POST['bidang_keilmuan']) ? $_POST['bidang_keilmuan'] : '' ?>">
                    </div>
                </div>

                <!-- INPUT FOTO -->
                <div class="mb-3">
                    <label for="foto_dosen" class="form-label">Foto Dosen</label>
                    <input type="file" class="form-control" id="foto_dosen" name="foto_dosen" accept="image/*">
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
