<!DOCTYPE html>
<html lang="en">
<head>
    <title>crud php kelas 12</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
  
</head>
<body class="text-bg-dark">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <span class="navbar-brand fw-bold" style="color: cyan; text-shadow: 0 0 10px #00ffcc;">
      Tripora
    </span>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="launchpage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="aboutus.php">About us</a></li>
        <li class="nav-item"><a class="nav-link" href="signin.php">Sign in</a></li>
      </ul>
    </div>
  </div>
</nav>
<br>
<br>
<br>
<br>
    <?php
    include 'koneksi.php';
    $username = $_GET['id'];
    $data = mysqli_query($koneksi, "select * from pariwisata where username='$username'");
    while($d= mysqli_fetch_array($data)){
    ?>
    <form method="post" action="ubah.php" style="padding-left:600px;padding-right:650px">
        <fieldset>
        <table>
            <tr>
                <td>nama</td>
                <td>
                <input type="hidden" name="username" value="<?php echo $d['username'];?>">
                    <input type="text" name="nama" value="<?php echo $d['nama'];?>">
                </td>
            </tr>
            <tr>
                <td>Umur</td>
                <td><input type="number" name="umur" value="<?php echo $d['umur'];?>"></td>
            </tr>
            <tr>
                <td>Negara asal</td>
                <td><input type="text" name="na" value="<?php echo $d['na'];?>"></td>
            </tr>
            <tr>
                <td>Negara tujuan</td>
                <td><input type="text" name="nt" value="<?php echo $d['nt'];?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="simpan"></td>
                <input type="hidden" name="username" value="<?php echo $d['username'];?>">
            </tr>
    </fieldset>
    </table>
    </form>
    <?php
    }
    
    ?>
</body>
</html>