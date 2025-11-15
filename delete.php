<?php
include 'koneksi.php';
$username=$_GET['id'];
mysqli_query($koneksi, "delete from pariwisata where username='$username'");
header("location:home.php");
?>