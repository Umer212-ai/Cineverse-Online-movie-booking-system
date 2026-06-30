<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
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
    <div class="login-card">
    <h3 class="text-center mb-4 ">Login</h3>
    <form method = "POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name = "username" class="form-control" id="username" placeholder="Enter username">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name = "password" class="form-control" id="password" placeholder="Enter password">
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </form>
  </div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
session_start();
$conn = mysqli_connect("localhost","root","","eproject");

if($conn->connect_error){
    die("database connection is failed:" .$conn->connect_error);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // $sql = "INSERT INTO admins (username, password) VALUES ('admin', '1234')";
    // $result = mysqli_query($conn, $sql);


    $sql = "SELECT * FROM admins WHERE username = '$username'";
    $res = mysqli_query($conn,$sql);
    $admin = mysqli_fetch_assoc($res);

    
    if ($admin && $password === $admin['password']) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.html");
    }else{
        echo "INVALID username or password";
    }
}
?>
<!-- <form method="POST">
    <h2>Admin Login</h2>
    <input type="text" name = "username" placeholder = "username" required> <br>
    <input type="password" name = "password" placeholder = "Password" required> <br>
    <button type = "submit">Login</button>
</form> -->