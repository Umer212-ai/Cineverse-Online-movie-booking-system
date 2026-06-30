

<?php
session_start();
// Database connection
$conn = mysqli_connect("localhost", "root", "", "eproject");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch all movies from the database
$movies = [];
$query = "SELECT id, title, description, rating, image_url, created_at, trailer_url FROM movies";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Movie Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            --success: #4caf50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--primary);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: var(--secondary);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-header h2 {
            color: var(--gold);
            font-size: 1.5rem;
        }

        .sidebar-header i {
            font-size: 1.8rem;
            color: var(--gold);
        }

        .nav-links {
            padding: 1.5rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0.9rem 1.5rem;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--accent);
        }

        .nav-link i {
            width: 24px;
            text-align: center;
            color: var(--accent-light);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dashboard-header h1 {
            font-size: 2rem;
            color: var(--light);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--accent), var(--accent-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--secondary);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-card .title {
            color: var(--text-secondary);
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .stat-card .trend {
            display: flex;
            align-items: center;
            color: var(--success);
            font-size: 0.9rem;
        }

        .trend.down {
            color: var(--accent);
        }

        /* Movies Table */
        .movies-table-container {
            background: var(--secondary);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-header h2 {
            font-size: 1.5rem;
        }

        .add-movie-btn {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.7rem 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(255, 255, 255, 0.05);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        td {
            padding: 1rem;
            color: var(--text);
        }

        .id-cell {
            font-weight: bold;
            color: var(--accent-light);
        }

        .movie-info-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .movie-poster {
            width: 60px;
            height: 80px;
            border-radius: 5px;
            background-size: cover;
            background-position: center;
        }

        .movie-title {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .rating-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 215, 0, 0.15);
            color: var(--gold);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .action-cell {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--text);
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .edit-btn {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }

        .edit-btn:hover {
            background: rgba(76, 175, 80, 0.3);
        }

        .delete-btn {
            background: rgba(230, 57, 70, 0.1);
            color: var(--accent);
        }

        .delete-btn:hover {
            background: rgba(230, 57, 70, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header span, .nav-link span {
                display: none;
            }
            
            .sidebar-header {
                justify-content: center;
            }
            
            .nav-link {
                justify-content: center;
                padding: 1rem;
            }
            
            .main-content {
                margin-left: 70px;
                padding: 1rem;
            }
            
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-crown"></i>
            <h2><span>AdminPro</span></h2>
        </div>
        
        <div class="nav-links">
            <a href="dashboard.html" class="nav-link">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
            <a href="manage_movies.php" class="nav-link">
                <i class="fas fa-film"></i> <span>Manage Movies</span>
            </a>
            <a href="manage_theaters.php" class="nav-link">
                <i class="fas fa-building"></i> <span>Manage Theaters</span>
            </a>
            <a href="manage_booking.php" class="nav-link active">
                <i class="fas fa-ticket-alt"></i> <span>Manage Booking</span>
            </a>
            <a href="View_all_movies.php" class="nav-link">
                <i class="fas fa-list"></i> <span>View All Movies</span>
            </a>
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <h1>Movie Management</h1>
            <div class="admin-info">
                <div class="admin-avatar">A</div>
                <div>
                    <h3>Admin User</h3>
                    <p>Administrator</p>
                </div>
            </div>
      </div> 
        <div class="movies-table-container">
            <div class="table-header">
                <h2>All Movies</h2>
                <button class="add-movie-btn">
                    <i class="fas fa-plus"></i>
                    Add New Movie
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Movie</th>
                        <th>Description</th>
                        <th>Rating</th>
                        <th>Image URL</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                    <tr>
                        <td class="id-cell"><?php echo htmlspecialchars($movie['id']); ?></td>
                        <td>
                            <div class="movie-info-cell">
                                <div class="movie-poster" style="background-image: url('<?php echo htmlspecialchars($movie['image_url']); ?>')"></div>
                                <div>
                                    <div class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="description"><?php echo htmlspecialchars(substr($movie['description'], 0, 80)); ?>...</div>
                        </td>
                        <td>
                            <div class="rating-badge">
                                <i class="fas fa-star"></i>
                                <?php echo htmlspecialchars($movie['rating']); ?>
                            </div>
                        </td>
                        <td>
                            <div class="url"><?php echo htmlspecialchars(substr($movie['image_url'], 0, 20)); ?>...</div>
                        </td>
                        <td>
                            <div class="date"><?php echo htmlspecialchars($movie['created_at']); ?></div>
                        </td>
                      <td>
                          <div class="action-cell"> 
                            <a href="edit_movie.php?id=<?= $movie['id'] ?>" class="action-btn edit-btn"><i class="fas fa-edit"></i></a>
                            <a href="delete_movie.php?id=<?= $movie['id'] ?>" class="action-btn delete-btn"><i class="fas fa-trash"></i></a>
                         </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
              
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Highlight active nav link
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const currentPage = window.location.pathname.split('/').pop();
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
                
                link.addEventListener('click', function() {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
            
            // Add movie button
            const addMovieBtn = document.querySelector('.add-movie-btn');
            addMovieBtn.addEventListener('click', function() {
                alert('Add new movie functionality would open a modal here.');
            });
        });
    </script>
</body>
</html>