<?php 
include 'navbar.php';
include 'koneksi.php';

if (!isset($_GET['nidn'])) {
    echo "<script>alert('NIDN tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$nidn = $_GET['nidn'];

$stmt = $koneksi->prepare("SELECT * FROM tbl_ridhoputraefendi WHERE nidn = ?");
$stmt->bind_param("s", $nidn);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data dosen tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<div class="container mt-4">
    <div class="card" style="border:1px solid #ddd; border-radius:0;">
        <div class="card-header bg-light" style="border-bottom:1px solid #ccc;">
            <h5 class="m-0">Detail Dosen</h5>
        </div>

        <div class="card-body">
            <div class="row">
                
                <!-- Foto -->
                <div class="col-md-4 text-center mb-3">
                    <img src="uploads/<?= htmlspecialchars($data['foto_dosen']); ?>" 
                        alt="Foto Dosen"
                        style="width:180px; height:180px; object-fit:cover; border:1px solid #ccc; padding:3px;">
                    <h5 class="mt-3"><?= htmlspecialchars($data['nama_dosen']); ?></h5>
                </div>

                <!-- Data -->
                <div class="col-md-8">
                    <table class="table table-bordered" style="border:1px solid #ccc;">
                        <tr>
                            <th width="35%">NIDN</th>
                            <td><?= htmlspecialchars($data['nidn']); ?></td>
                        </tr>
                        <tr>
                            <th>Pendidikan</th>
                            <td><?= htmlspecialchars($data['jenjang_pendidikan']); ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Mulai Tugas</th>
                            <td><?= htmlspecialchars($data['tgl_mulai_tugas']); ?></td>
                        </tr>
                        <tr>
                            <th>Bidang Keilmuan</th>
                            <td><?= htmlspecialchars($data['bidang_keilmuan']); ?></td>
                        </tr>
                    </table>

                    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
                    <a href="edit.php?nidn=<?= $nidn ?>" class="btn btn-warning btn-sm">Edit Data</a>
                </div>

            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
