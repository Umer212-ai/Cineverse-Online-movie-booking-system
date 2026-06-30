<?php
session_start();
if (isset($_POST['add'])) {
    $conn = mysqli_connect("localhost","root","","eproject");

    $title = $_POST['title'];
    $description = $_POST['description'];
    $rating = $_POST['rating'];
    $trailer_url = $_POST['trailer_url'];
    $genre = $_POST['genre']; // new
    $duration = $_POST['duration']; // new
    $time_slot_1 = $_POST['time_slot_1'];
    $time_slot_2 = $_POST['time_slot_2'];
    $category = $_POST['category'];


    // Upload image
    $image_url = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $image_url = "../assets/uploads/" . $filename;
        }
    }

    $sql ="INSERT INTO movies (title, description, rating, image_url, trailer_url, genre, duration, category , time_slot_1, time_slot_2)
        VALUES ('$title', '$description', '$rating', '$image_url', '$trailer_url', '$genre', '$duration', '$category',  '$time_slot_1', '$time_slot_2')";
    
    $res = mysqli_query($conn, $sql);       

    if ($res === TRUE) {
        header("Location: manage_movies.php?success=1");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Management System</title>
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
        
        .nav-link.active {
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
        
        .user-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .notification-bell {
            position: relative;
            font-size: 1.3rem;
            color: var(--text);
            cursor: pointer;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--accent), var(--accent-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        /* Form Container */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .card {
            background: var(--secondary);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(120deg, var(--accent), var(--accent-light));
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .card-header h2 {
            font-size: 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            color: var(--success);
            border: 1px solid rgba(76, 175, 80, 0.5);
        }
        
        .alert-error {
            background: rgba(230, 57, 70, 0.2);
            color: var(--accent);
            border: 1px solid rgba(230, 57, 70, 0.5);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--gold);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .upload-container {
            margin-bottom: 20px;
        }
        
        .upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.05);
            position: relative;
        }
        
        .upload-area:hover {
            border-color: var(--gold);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .upload-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .upload-text h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--text);
        }
        
        .upload-text p {
            color: var(--text-secondary);
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }
        
        .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }
        
        .image-preview {
            width: 100%;
            max-width: 300px;
            height: 180px;
            margin: 0 auto;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .default-preview {
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .default-preview i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: var(--text-secondary);
        }
        
        .btn-submit {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(120deg, var(--accent), var(--accent-light));
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.4);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        select.form-select {
  padding: 10px 15px;
  font-size: 1rem;
  border-radius: 8px;
  border: 1px solid var(--accent);
  background-color: var(--secondary);
  color: var(--text);
  transition: all 0.3s ease;
}

select.form-select:focus {
  outline: none;
  box-shadow: 0 0 5px var(--accent-light);
  border-color: var(--accent-light);
}

        label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    color: var(--light);
    font-size: 0.95rem;
}

input[type="text"] {
    width: 100%;
    padding: 10px 14px;
    margin-bottom: 20px;
    border: none;
    border-radius: 6px;
    background-color: var(--light);
    color: var(--primary);
    font-size: 1rem;
    transition: all 0.3s ease;
}

input[type="text"]:focus {
    outline: none;
    box-shadow: 0 0 0 3px var(--accent-light);
    background-color: #fff;
}

        
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                position: static;
            }
        }
    </style>
</head>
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
                    <i class="fas fa-users"></i> manage_movies
                </a>
                <a href="manage_theaters.php" class="nav-link">
                    <i class="fas fa-box"></i> manage_theaters
                </a>
                <a href="manage_booking.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> manage_booking
                </a>
                <a href="View_all_movies.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> View_all_movies
                </a>
                <a href="view_all_theaters.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> View_all_Theeaters
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
         <div class="main-content">
            <div class="header">
                <h1>Add New Movie</h1>
                <div class="user-actions">
                    
                    <div class="user-profile">
                        <div class="user-avatar">AD</div>
                        <div>
                            <div>Admin User</div>
                            <div class="text-secondary">Administrator</div>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="form-container">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-plus-circle"></i> Movie Details</h2>
                    </div>
                    <div class="card-body">
                        
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Movie added successfully to the database!
                            </div>
            
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i> 
                            </div>
                  
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="title">Movie Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter movie title" required>
                            </div>
                             <div class="form-group">
                                <label for="Rating">Movie Rating</label>
                                <input type="text" class="form-control" id="raing" name="rating" placeholder="Enter movie rating" required>
                            </div>
                        <div class="form-group">
                            <label for="trailer_url">Trailer URL</label>
                            <input type="text" class="form-control" id="trailer_url" name="trailer_url" placeholder="Enter YouTube embed link" required>
                        </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="genre">Genre</label>
                                    <select class="form-control" id="genre" name="genre" required>
                                        <option value="">Select genre</option>
                                        <option value="Action">Action</option>
                                        <option value="Comedy">Comedy</option>
                                        <option value="Drama">Drama</option>
                                        <option value="Horror">Horror</option>
                                        <option value="Sci-Fi">Science Fiction</option>
                                        <option value="Romance">Romance</option>
                                        <option value="Thriller">Thriller</option>
                                        <option value="Fantasy">Fantasy</option>
                                    </select>
                                </div>
                                                                
                                <div class="form-group">
                                    <label for="duration">Duration (minutes)</label>
                                    <input type="text" class="form-control" id="duration" name="duration" placeholder="e.g. 1h 35m" required>

                                </div>
                            </div>
                               <label for="category" class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="adult" selected>Adult</option>
                                    <option value="kid">Kid</option>
                                </select>                           
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" placeholder="Enter movie description" rows="4" required></textarea>
                            </div>
                            <label>Time Slot 1</label>
                            <input type="text" name="time_slot_1" placeholder="e.g. 10:00 AM" required>

                            <label>Time Slot 2</label>
                            <input type="text" name="time_slot_2" placeholder="e.g. 1:30 PM" required>

                            
                            <div class="upload-container">
                                <label>Movie Poster</label>
                                <div class="upload-area" id="uploadArea">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="upload-text">
                                        <h3>Upload Movie Poster</h3>
                                        <p>Click or drag & drop to upload</p>
                                        <p class="text-muted">Supports JPG, PNG, JPEG up to 5MB</p>
                                    </div>
                                    <input type="file" class="file-input" id="image" name="poster" accept="image/*" required>
                                </div>
                                
                                <div class="preview-container" id="previewContainer">
                                    <div class="image-preview">
                                        <div class="default-preview">
                                            <i class="fas fa-camera"></i>
                                            <p>No image selected</p>
                                        </div>
                                        <img id="previewImage" src="" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="add" class="btn-submit">
                                <i class="fas fa-save"></i> Add Movie Image
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Image preview functionality
        const fileInput = document.getElementById('image');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const defaultPreview = document.querySelector('.default-preview');
        
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                    defaultPreview.style.display = 'none';
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            let valid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--accent)';
                    valid = false;
                    
                    // Add shake animation
                    field.animate([
                        { transform: 'translateX(0)' },
                        { transform: 'translateX(-5px)' },
                        { transform: 'translateX(5px)' },
                        { transform: 'translateX(0)' }
                    ], {
                        duration: 300,
                        iterations: 2
                    });
                } else {
                    field.style.borderColor = '';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill all required fields correctly');
            }
        });
        
        // Highlight required fields when leaving them
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = 'var(--accent)';
                } else {
                    this.style.borderColor = '';
                }
            });
        });
    </script>
</body>
</html>