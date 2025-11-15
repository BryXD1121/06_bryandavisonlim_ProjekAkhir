<?php
include 'Koneksi.php';
 
$username = $_POST['username'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$na = $_POST['na'];
$nt = $_POST['nt'];

mysqli_query($koneksi, "insert into pariwisata(username,nama,umur,na,nt) values('$username','$nama', '$umur','$na', '$nt')");
header("location:home.php");

?>