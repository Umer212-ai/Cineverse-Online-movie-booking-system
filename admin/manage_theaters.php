<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "eproject");

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $facilities = $_POST['facilities'];
    
    // File upload handling
    if ($_FILES["poster"]["error"] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $filename = basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $filename;
        
        // Try to upload file
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            // Insert into database
            $sql = "INSERT INTO theaters (name, description, location,facilities, image_url) 
                    VALUES ('$name', '$description', '$location','$facilities', '$filename')";
            
            mysqli_query($conn, $sql);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theater Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: var(--secondary);
            padding: 20px 0;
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
            padding: 12px 20px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
        }
        
        .nav-link i {
            width: 30px;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        .   
        .nav-link.active {
            background: var(--accent);
            color: white;
        } {
            background: var(--accent);
            color: white;
        }
        
        /* Main Content Area */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            text-decoration: none;
        }
        
        .nav-links {
            padding: 0 15px;
            display: block;
        }
        
        .nav-link {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--gold);
        }
        
        .page-title {
            text-align: center;
            margin: 40px 0;
            color: var(--gold);
            font-size: 2.8rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        /* Management Section */
        .management-section {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-bottom: 60px;
        }
        
        @media (max-width: 1100px) {
            .management-section {
                grid-template-columns: 1fr;
            }
        }
        
        .form-container {
            background: rgba(28, 44, 76, 0.7);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .section-title {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--gold);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .section-title i {
            font-size: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--text-secondary);
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.07);
            color: var(--text);
            font-size: 1rem;
        }
        
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-light);
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.25);
            background: rgba(255, 255, 255, 0.1);
        }
        
        .btn {
            padding: 14px 25px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: block;
            width: 100%;
            margin-top: 20px;
            background: var(--accent);
            color: white;
            box-shadow: 0 4px 6px rgba(230, 57, 70, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn:hover {
            background: var(--accent-light);
            box-shadow: 0 7px 14px rgba(230, 57, 70, 0.4);
            transform: translateY(-3px);
        }
        
        /* Theaters Grid */
        .theaters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .theater-card {
            background: rgba(28, 44, 76, 0.7);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            transform: translateY(0);
            animation: fadeIn 0.5s ease;
            border: 1px solid rgba(255, 215, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .theater-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 215, 0, 0.3);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .theater-image {
            height: 250px;
            overflow: hidden;
        }
        
        .theater-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .theater-card:hover .theater-image img {
            transform: scale(1.05);
        }
        
        .theater-info {
            padding: 25px;
        }
        
        .theater-name {
            font-size: 1.8rem;
            color: var(--gold);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .theater-location {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        
        .theater-description {
            color: var(--text-secondary);
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 1.05rem;
        }
        
        .theater-facilities {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .facility-tag {
            background: rgba(230, 57, 70, 0.2);
            color: var(--accent-light);
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .theater-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }
        
        .stat {
            text-align: center;
        }
        .form-container {
             max-width: 800px;
            margin: 0 auto;
        }

        

        
        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }
            
            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .page-title {
                font-size: 2.2rem;
            }
            
            .theater-name {
                font-size: 1.5rem;
            }
            
            .management-section {
                gap: 20px;
            }
        }
    </style>
</head>
<body>
 <body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>
                    <i class="fas fa-crown"></i>
                    <span>AdminPro</span>
                </h2>
            </div>
            <div class="nav-links">
                <a href="dashboard.html" class="nav-link active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="manage_movies.php" class="nav-link">
                    <i class="fas fa-users"></i> Manage Movies
                </a>
                <a href="manage_theaters.php" class="nav-link ">
                    <i class="fas fa-box"></i> Manage Theaters
                </a>
                <a href="manage_booking.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> Manage Booking
                </a>
                <a href="View_all_movies.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> View_all_movies
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">


            <!-- Centered Form Section -->
            <div class="form-container">
                <h2 class="section-title">
                    <i class="fas fa-plus-circle"></i> Add New Theater
                </h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">
                            <i class="fas fa-landmark"></i> Theater Name
                        </label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i> Description
                        </label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">
                            <i class="fas fa-map-marker-alt"></i> Location
                        </label>
                        <input type="text" id="location" name="location" required>
                    </div>

                    <div class="form-group">
                         <label for="facilities">Facilities (comma separated):</label>
                    <input type="text" class="form-control" name="facilities" placeholder="e.g. IMAX, Dolby Atmos" required>


                    </div>
                   
                    
                    <div class="form-group">
                        <label for="poster">
                            <i class="fas fa-camera"></i> Theater Image
                        </label>
                        <input type="file" id="poster" name="poster" accept="image/*" required>
                    </div>

                    
                    <button type="submit" name="add" class="btn">
                        <i class="fas fa-plus-circle"></i> Add Theater
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</body>
</html>