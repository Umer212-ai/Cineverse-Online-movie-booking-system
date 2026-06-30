<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "eproject");

if (isset($_POST['Login'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE name='$username' AND email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id']; // ✅ Save user ID in session
        $_SESSION['user'] = $user['name'];  // ✅ Optional user name

        // ✅ Redirect back to original page if set
        if (isset($_SESSION['redirect_after_login'])) {
            $redirectPage = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirectPage");
        } else {
            header("Location: book_movie.php"); // Default fallback
        }
        exit();
    } else {
        echo "Invalid credentials!";
    }
}
?>




<!DOCTYPE html>
<body lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Movie Booking System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      background: linear-gradient(rgba(15, 27, 49, 0.8), rgba(15, 27, 49, 0.9)), url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-card {
      background: var(--secondary);    
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      animation: slideIn 0.7s ease;
    }
    @keyframes slideIn {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(32, 58, 67, 0.4);
    }
  </style>
</head>

      <!-- <header>
  <nav class="navbar w-100 m-0 px-0">
    <div class="d-flex justify-content-between align-items-center w-100 px-4">
      <a href="index.php" class="logo">
        <i class="fas fa-film"></i>
        CineVerse Pro
      </a>
      <ul class="nav-links d-flex list-unstyled mb-0">
        <li class="ms-3"><a href="index.php" class="nav-link">Home</a></li>
        <li class="ms-3"><a href="theaters.html" class="nav-link">Theaters</a></li>
        <li class="ms-3"><a href="book_movie.php" class="nav-link">Booking</a></li>
        <li class="ms-3"><a href="reviews.html" class="nav-link">Reviews</a></li>
      </ul>
      <div class="nav-actions d-flex gap-2">
        <a href="Login.php"><button class="btn btn-outline">Login</button></a>
        <button class="btn btn-primary" id="register-btn">Register</button>
      </div>
    </div>
  </nav>
</header> -->

    <?php include 'header.php' ?> 



  <div class="login-card">
    <h3 class="text-center mb-4">Login</h3>
    <form action = "login.php" method = "POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name ="username" placeholder="Enter username">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Password</label>
        <input type="email" class="form-control" name ="email" placeholder="Enter Email">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name ="password" placeholder="Enter password">
      </div>
      <div class="d-grid">
        <button type="submit" name="Login" class="btn btn-primary">Login</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
