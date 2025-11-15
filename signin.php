<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM signup WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['nl'] = $user['nl'];
        $_SESSION['gender']=$user['gender'];
        $_SESSION['email']=$user['email'];
        header("Location: home.php");
        exit;
    } 
    else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tripora — Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
  <link href="style.css" rel="stylesheet">

</head>

<body class="text-bg-dark">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <span class="navbar-brand fw-bold" style="color: cyan; text-shadow: 0 0 10px #00ffcc;">
      Tripora
    </span>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="launchpage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="aboutus.php">About us</a></li>
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="signin.php">Sign in</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- LOGIN FORM CARD -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card p-4 rounded shadow-lg" 
       style="width: 380px; background: rgba(0,0,0,0.3); backdrop-filter: blur(6px); color:white;">

    <h2 class="text-center mb-4">Login</h2>

    <form method="post">

      <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Username:</label>
        <div class="col-sm-7">
          <input type="text" name="username" class="form-control" placeholder="username" required>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Password:</label>
        <div class="col-sm-7">
          <input type="password" name="password" class="form-control" placeholder="password" required>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" name="login" class="btn btn-light mt-2">Login</button>
      </div>

    </form>

    <p class="text-center mt-3">
      Don't have an account? <a href="signup.php" class="text-info">Register here</a>
    </p>

  </div>
</div>

</body>
</html>
