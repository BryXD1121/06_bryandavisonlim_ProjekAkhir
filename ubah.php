<?php
include 'koneksi.php';

$username = $_POST['username'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$na = $_POST['na'];
$nt = $_POST['nt'];

mysqli_query($koneksi,"update pariwisata set nama='$nama', umur='$umur', na='$na', nt='$nt' where username='$username'");
header("location:home.php");
?>