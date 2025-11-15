<!DOCTYPE html>
<head>
    <title>CRUD PHP</title>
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
    <button class="button1" style="background:darkgray"><a href="home.php"> kembali </a></button>
    <br/>
    <br/>
    <h3 style="text-align:center">Tambah data</h3>
    <form method="post" action="tambahaksi.php" style="padding-left:600px;padding-right:650px">
    <fieldset>
    <legend>Form Input</legend>
                <table>
                <tr>
                    <td>Username</td>
                    <td><input type="text" name="username"></td>
</tr>
                <tr>
                   <td>Nama</td>
                    <td><input type="text" name="nama"></td>
                </tr>
                <tr>
                    <td>Umur</td>
                    <td><input type="number" name="umur"></td>
                </tr>
                    <td>Negara asal</td>
                    <td><input type="text" name="na"></td>
                </tr>
                <tr>
                    <td>Negara tujuan</td>
                    <td><input type="text" name="nt"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="simpan"></td>
                </tr>
                </table>
        </fieldset>
    </form>
</body>
</html>