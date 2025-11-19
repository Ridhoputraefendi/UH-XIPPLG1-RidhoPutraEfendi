<?php include 'koneksi.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Dosen</h3>
        <a href="tambah.php" class="btn btn-success">Tambah Dosen</a>
    </div>

    <!-- Search Form -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="cari" class="form-control"
                   placeholder="Cari NIDN atau Nama Dosen..."
                   value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
            <?php if(isset($_GET['cari']) && !empty($_GET['cari'])): ?>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Dosen</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>NIDN</th>
                            <th>Nama Dosen</th>
                            <th>Pendidikan</th>
                            <th>Foto</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $cari = isset($_GET['cari']) ? $_GET['cari'] : '';
                    $query = mysqli_query($koneksi,
                      "SELECT * FROM tbl_ridhoputraefendi 
                       WHERE nama_dosen LIKE '%$cari%' 
                       OR nidn LIKE '%$cari%'
                       ORDER BY nama_dosen ASC");

                    if (!$query) {
                        echo '<tr><td colspan="5" class="text-center text-danger py-4">Error: ' . mysqli_error($koneksi) . '</td></tr>';
                    }
                    else if (mysqli_num_rows($query) == 0) {
                        echo '<tr><td colspan="5" class="text-center text-muted py-5">Tidak ada data dosen</td></tr>';
                    }
                    else {
                        while ($row = mysqli_fetch_array($query)) {
                    ?>
                        <tr>
                            <td><?= $row['nidn']; ?></td>
                            <td><?= $row['nama_dosen']; ?></td>
                            <td>
                                <span class="badge bg-success"><?= $row['jenjang_pendidikan']; ?></span>
                            </td>

                            <!-- FOTO DOSEN -->
                            <td>
                                <?php if (!empty($row['foto_dosen'])): ?>
                                    <img src="uploads/<?= $row['foto_dosen']; ?>"
                                         alt="Foto Dosen"
                                         width="60" height="60"
                                         style="object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>

                            <!-- Aksi -->
                            <td class="text-center">
                                <a href="detail.php?nidn=<?= $row['nidn']; ?>" class="btn btn-info btn-sm">Detail</a>
                                <a href="edit.php?nidn=<?= $row['nidn']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?nidn=<?= $row['nidn']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data dosen <?= addslashes($row['nama_dosen']); ?>?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php 
                        }
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info Footer -->
    <div class="mt-3 text-center text-muted">
        <small>Total Data: 
            <?php
            if ($query) {
                echo mysqli_num_rows($query) . ' dosen';
            } else {
                echo '0 dosen';
            }
            ?>
        </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
