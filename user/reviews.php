<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eproject");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = basename($_SERVER['PHP_SELF']); // Save current page
    header("Location: Login.php");
    exit();
}

// Get movies list
$movies = [];
$movieResult = $conn->query("SELECT id, title FROM movies");
while ($row = $movieResult->fetch_assoc()) {
    $movies[] = $row;
}

// Handle Review Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $reviewer_name = mysqli_real_escape_string($conn, $_POST['reviewer_name']);
    $movie_id = intval($_POST['movie_id']);
    $rating = intval($_POST['rating']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);

    // Get logged-in user's name
    $userCheck = $conn->query("SELECT name FROM users WHERE id = '$user_id'");
    $userData = $userCheck->fetch_assoc();
    $logged_name = $userData['name'];

    // Name validation
    if (strtolower(trim($reviewer_name)) !== strtolower(trim($logged_name))) {
        $error = "Name does not match your logged-in account.";
    } 
    // Rating validation (1-5 to match database constraint)
    elseif ($rating < 1 || $rating > 10) {
        $error = "Rating must be between 1 and 5";
    } 
    // Insert review
    else {
        $insert = "INSERT INTO reviews (user_id, reviewer_name, movie_id, rating, review, created_at)
                   VALUES ('$user_id', '$reviewer_name', '$movie_id', '$rating', '$review', NOW())";

        if ($conn->query($insert)) {
            $success = "Review submitted successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// Fetch all reviews
$query = "SELECT r.*, m.title AS movie_title
          FROM reviews r
          JOIN movies m ON r.movie_id = m.id
          ORDER BY r.created_at DESC";
$reviews = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews | CineVerse Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--text);
            min-height: 100vh;
            /* padding: 20px; */
        }
        
        .container {
            max-width: 1000px;
            margin: 80px auto;
            padding: 20px;
        }
        
        .section-title {
            text-align: center;
            color: var(--gold);
            font-size: 2.5rem;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }
        
        .reviews-container {
            display: flex;
            flex-direction: column;
            gap: 25px;
            margin-bottom: 50px;
        }
        
        .review-card {
            background: var(--secondary);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .reviewer {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .reviewer-avatar {
            width: 50px;
            height: 50px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .review-info {
            display: flex;
            flex-direction: column;
        }
        
        .review-name {
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .review-date {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-top: 3px;
        }
        
        .review-rating {
            background: rgba(230, 57, 70, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .review-content {
            flex-grow: 1;
        }
        
       .movie-title {
    color: var(--gold);
    font-size: 1.3rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: flex-start; /* 👈 This forces it to the left */
}

        
        .movie-title i {
            color: var(--accent);
        }
        
        .review-text {
            color: var(--text-secondary);
            line-height: 1.7;
            font-size: 1rem;
        }
        
        .review-form-container {
            background: var(--secondary);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        
        .form-title {
            color: var(--gold);
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--text);
            font-size: 1.1rem;
        }
        
        .form-input {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            background: rgba(15, 27, 49, 0.7);
            border: 2px solid rgba(52, 68, 102, 0.5);
            color: var(--text);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.2);
        }
        
        textarea.form-input {
            min-height: 150px;
            resize: vertical;
        }
        
        .rating-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .rating-stars {
            display: flex;
            gap: 8px;
            margin-top: 5px;
            flex-wrap: wrap;
        }
        
        .rating-stars .star {
            font-size: 2.2rem;
            color: var(--text-secondary);
            cursor: pointer;
            transition: transform 0.2s ease, color 0.2s ease;
        }
        
        .rating-stars .star:hover {
            transform: scale(1.2);
        }
        
        .rating-stars .star.selected {
            color: var(--gold);
            transform: scale(1.2);
        }
        
        .rating-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--gold);
            margin-left: 10px;
        }
        
        .submit-btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: var(--accent);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background: var(--accent-light);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
        }
        
        .notification {
            padding: 15px 20px;
            border-radius: 10px;
            margin: 20px 0;
            font-weight: 500;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        
        .success {
            background: rgba(76, 175, 80, 0.2);
            border: 2px solid var(--success);
            color: var(--success);
        }
        
        .error {
            background: rgba(230, 57, 70, 0.2);
            border: 2px solid var(--accent);
            color: var(--accent-light);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 40px auto;
                padding: 15px;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .reviews-container {
                grid-template-columns: 1fr;
            }
            
            .review-form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- <header>
      <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-film"></i>
                CineVerse Pro
            </a>
            <ul class="nav-links d-flex list-unstyled mb-0">
                <li><a href="index.php" class = "nav-link">Home</a></li>
                <li><a href="theaters.php" class="nav-link">Theaters</a></li>
                <li><a href="book_movie.php" class="nav-link">Booking</a></li>
                <li><a href="reviews.html" class="nav-link ">Reviews</a></li>
            </ul>
              <div class="nav-actions d-flex gap-2">
              <?php if (isset($_SESSION['user_id'])): ?>
                <form action="logout.php" method="post" action = "logout.php" style="margin: 0;">
                  <button type="submit" class="btn btn-outline">Logout</button>
                </form>
              <?php else: ?>
                <a href="Login.php"><button class="btn btn-outline">Login</button></a>
                <a href="register.php"><button class="btn btn-primary">Register</button></a>
              <?php endif; ?>
            </div>
        </nav>
    </header> -->

    <?php include 'header.php' ?> 
    <div class="container">
        <h1 class="section-title">Movie Reviews</h1>
        
        <?php if(isset($success)): ?>
            <div class="notification success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="notification error"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="reviews-container">
            <?php if($reviews->num_rows > 0): ?>
                <?php while ($r = $reviews->fetch_assoc()): 
                    $initials = strtoupper(substr($r['reviewer_name'], 0, 2));
                    $review_date = date("F d, Y", strtotime($r['created_at']));
                ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer">
                                <div class="reviewer-avatar"><?= $initials ?></div>
                                <div class="review-info">
                                    <div class="review-name"><?= htmlspecialchars($r['reviewer_name']) ?></div>
                                    <div class="review-date"><?= $review_date ?></div>
                                </div>
                            </div>
                            <div class="review-rating">
                                <i class="fas fa-star"></i> <?= $r['rating'] ?>/10
                            </div>
                        </div>
                        
                        <div class="review-content">
                            <div class="movie-title">
                                <i class="fas fa-film"></i>
                                <?= htmlspecialchars($r['movie_title']) ?>
                            </div>
                            <p class="review-text"><?= htmlspecialchars($r['review']) ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-reviews" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-secondary);">
                    <i class="fas fa-comment-slash" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <h3>No reviews yet. Be the first to share your thoughts!</h3>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="review-form-container">
            <h2 class="form-title">Share Your Review</h2>
            <form method="post">
                <div class="form-group">
                    <label class="form-label" for="reviewer_name">Your Name</label>
                    <input type="text" id="reviewer_name" name="reviewer_name" 
                           value="<?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '' ?>" 
                           class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="movie_id">Select Movie</label>
                    <select name="movie_id" id="movie_id" class="form-input" required>
                        <option value="">Choose a movie</option>
                        <?php foreach ($movies as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Rating (1-10)</label>
                    <div class="rating-container">
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <i class="fas fa-star star" data-value="<?= $i ?>"></i>
                            <?php endfor; ?>
                            <span class="rating-value" id="rating-display">0/10</span>
                        </div>
                        <input type="hidden" name="rating" id="rating-value" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="review">Your Review</label>
                    <textarea id="review" name="review" class="form-input" required 
                              placeholder="Share your thoughts about the movie..."></textarea>
                </div>
                
                <button type="submit" name="submit_review" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Submit Review
                </button>
            </form>
        </div>
    </div>

    <script>
        // Star rating functionality
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating-value');
        const ratingDisplay = document.getElementById('rating-display');
        
        // Function to highlight stars
        function highlightStars(rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('selected');
                } else {
                    star.classList.remove('selected');
                }
            });
        }
        
        // Add click event to stars
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const rating = index + 1;
                ratingInput.value = rating;
                ratingDisplay.textContent = `${rating}/5`;
                highlightStars(rating);
            });
            
            // Add hover effect
            star.addEventListener('mouseover', () => {
                highlightStars(index + 1);
            });
            
            star.addEventListener('mouseout', () => {
                const currentRating = ratingInput.value ? parseInt(ratingInput.value) : 0;
                highlightStars(currentRating);
            });
        });
        
        // Auto-scroll to form after submission if there's a notification
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(isset($success) || isset($error)): ?>
                document.querySelector('.review-form-container').scrollIntoView({
                    behavior: 'smooth'
                });
            <?php endif; ?>
        });
    </script>
</body>
</html>