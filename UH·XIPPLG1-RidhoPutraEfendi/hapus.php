<?php
include 'koneksi.php';
$nidn = $_GET['nidn'];

mysqli_query($koneksi, "DELETE FROM tbl_ridhoputraefendi WHERE nidn='$nidn'");

header("Location: index.php");
?>
