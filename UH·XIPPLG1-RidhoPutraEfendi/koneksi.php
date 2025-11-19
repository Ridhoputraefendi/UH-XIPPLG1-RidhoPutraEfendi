<?php
$koneksi = mysqli_connect("localhost", "root", "", "uts_xipplg1_ridhoputraefendi");

if(!$koneksi){
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>
