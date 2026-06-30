<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "eproject");

// if (!isset($_SESSION['admin_id'])) {
//     header("Location: ../login.php");
//     exit();
// }

$result = mysqli_query($conn, "SELECT * FROM bookings");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Bookings | Admin Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #0f1b31;
      --secondary: #1c2c4c;
      --accent: #e63946;
      --accent-light: #ff5a67;
      --light: #f8f9fa;
      --gold: #ffd700;
      --text: #e9ecef;
      --text-secondary: #adb5bd;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: var(--primary);
      color: var(--text);
      overflow-x: hidden;
    }

    .dashboard-wrapper {
      display: flex;
    }

    .sidebar {
      width: 250px;
      background: var(--secondary);
      padding: 20px 0;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      box-shadow: 5px 0 15px rgba(0, 0, 0, 0.3);
      z-index: 100;
    }

    .sidebar-header {
      padding: 0 25px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 20px;
    }

    .sidebar-header h2 {
      font-weight: 600;
      font-size: 1.6rem;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-header h2 i {
      color: var(--gold);
      background: rgba(255, 215, 0, 0.1);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .nav-links {
      padding: 0 15px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 14px 20px;
      color: var(--text-secondary);
      text-decoration: none;
      border-radius: 8px;
      margin-bottom: 8px;
      transition: all 0.3s;
    }

    .nav-link:hover,
    .nav-link.active {
      background: rgba(255, 255, 255, 0.1);
      color: var(--text);
    }

    .nav-link i {
      width: 30px;
      font-size: 1.2rem;
      margin-right: 15px;
    }

    .nav-link.active {
      background: var(--accent);
      color: white;
    }

    .main-content {
      flex: 1;
      margin-left: 250px;
      padding: 30px;
      width: 100%;
    }

    h2 {
      color: var(--gold);
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: var(--secondary);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    th, td {
      padding: 1rem;
      text-align: center;
      border-bottom: 1px solid var(--light);
    }

    th {
      background-color: var(--accent);
      color: white;
    }

    .btn-danger, .btn-edit {
      padding: 5px 12px;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      font-weight: bold;
    }

    .btn-danger { background-color: #dc3545; }
    .btn-edit { background-color: #198754; }

    @media (max-width: 768px) {
      .dashboard-wrapper {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        position: static;
        height: auto;
      }

      .main-content {
        margin-left: 0;
        padding: 15px;
      }

      table {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <h2><i class="fas fa-crown"></i><span>AdminPro</span></h2>
      </div>
      <div class="nav-links">
        <a href="dashboard.html" class="nav-link">
          <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="manage_movies.php" class="nav-link">
          <i class="fas fa-film"></i> Manage Movies
        </a>
        <a href="manage_theaters.php" class="nav-link">
          <i class="fas fa-building"></i> Manage Theaters
        </a>
        <a href="manage_booking.php" class="nav-link active">
          <i class="fas fa-ticket-alt"></i> Manage Bookings
        </a>
        <a href="View_all_movies.php" class="nav-link">
          <i class="fas fa-eye"></i> View All Movies
        </a>
        <a href="logout.php" class="nav-link">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <h2>📋 Manage Bookings</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Seat Class</th>
            <th>Tickets</th>
            <th>Kid?</th>
            <th>Total Price</th>
            <th>Booking Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['seat_class'] ?></td>
            <td><?= $row['ticket_qty'] ?></td>
            <td><?= $row['is_kid'] ? 'Yes' : 'No' ?></td>
            <td>$<?= number_format($row['total_price'], 2) ?></td>
            <td><?= $row['booking_date'] ?></td>
            <td>
              <a href="edit_movie.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
              <a href="delete_movie.php?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
