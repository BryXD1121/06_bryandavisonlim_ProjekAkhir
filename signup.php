<?php
include 'koneksi.php';

if (isset($_POST['registration'])) {

    $username = $_POST['username'];
    $nama     = $_POST['nl'];
    $gender   = $_POST['gender'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $query = "INSERT INTO signup (username, nl, gender, email, password) VALUES ('$username', '$nama', '$gender', '$email', '$password')";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Registration successful! Please log in.');
                window.location='signin.php';
              </script>";
    } else {
        echo "Failed to register!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tripora — Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css">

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
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="signin.php">Sign in</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh">
  <div class="card p-4 rounded shadow-lg" style="width: 380px; background: rgba(0,0,0,0.3); backdrop-filter: blur(6px);color:white;">

    <h2 class="text-center mb-4">Create Account</h2>

    <form method="post">
    <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Your full name:</label>
        <div class="col-sm-7">
            <input type="text" name="nl" class="form-control" placeholder="nama lengkap" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Your username:</label>
        <div class="col-sm-7">
            <input type="text" name="username" class="form-control" placeholder="username" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Your gender:</label>
        <div class="col-sm-7">
            <input type="text" name="gender" class="form-control" placeholder="Male/Female/Others" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Your email:</label>
        <div class="col-sm-7">
            <input type="text" name="email" class="form-control" placeholder="email" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label class="col-sm-5 col-form-label">Password:</label>
        <div class="col-sm-7">
            <input type="password" name="password" class="form-control" placeholder="password" required>
        </div>
    </div>

    <div class="text-center">
        <button type="submit" name="registration" class="btn btn-light mt-2">Register</button>
    </div>
</form>


    <p class="text-center mt-3">
      Already have an account? <a href="signin.php" class="text-info">Login here</a>
    </p>

  </div>
</div>

</body>
</html>
