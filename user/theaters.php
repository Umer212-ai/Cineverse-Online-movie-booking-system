<?php

session_start();
?>
           <?php 
              $conn = mysqli_connect("localhost","root","","eproject");
              if ($conn->connect_error) 
              die("Connection failed: " . $conn->connect_error);    

              
              $theaters = [];
                $sql = "SELECT * FROM theaters ORDER BY id DESC"; // Fixed order by to use id instead of created_at
                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $theaters[] = $row;
                    }
                }
              ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Theaters | CineVerse Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <!-- <header>
        <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-film"></i>
                CineVerse Pro
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="theaters.php" class="nav-link active">Theaters</a></li>
                <li><a href="book_movie.php" class="nav-link">Booking</a></li>
                <li><a href="reviews.php" class="nav-link">Reviews</a></li>
            </ul>
            <div class="nav-actions">
                <button class="btn btn-outline" id="login-btn">Login</button>
                <button class="btn btn-primary" id="register-btn">Register</button>
            </div>
        </nav>
    </header> -->

    <?php include_once 'header.php'; ?>

    <div class="container">
        <h2 class="section-title">Our Theaters</h2>
        <div class="theaters-grid">

           
               
              
                    <?php if (count($theaters) > 0): ?>
                        <?php foreach ($theaters as $theater): ?>
                            <div class="theater-card">
                                <div class="theater-image">
                                    <img src="../admin/uploads/<?php echo htmlspecialchars($theater['image_url']); ?>" alt="<?php echo htmlspecialchars($theater['name']); ?>">
                                </div>
                                <div class="theater-info">
                                    <h2 class="theater-name">
                                        <i class="fas fa-film"></i>
                                        <?php echo htmlspecialchars($theater['name']); ?>
                                    </h2>
                                    
                                    <div class="theater-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo htmlspecialchars($theater['location']); ?></span>
                                    </div>
                                    
                                    <p class="theater-description">
                                        <?php echo htmlspecialchars($theater['description']); ?>
                                    </p>
                                    
                                    <div class="theater-facilities">

                                    <?php

                                        $facilitiesArray = explode(',', $theater['facilities']);
                                        echo '<div class="theater-facilities">';
                                        foreach ($facilitiesArray as $facility) {
                                                echo '<span class="facility-tag">' . htmlspecialchars(trim($facility)) . '</span>';
                                                }
                                        echo '</div>';


                                    ?>
                                        <!-- <span class="facility-tag"><i class="fas fa-dolby"></i> Dolby Atmos</span>
                                        <span class="facility-tag"><i class="fas fa-chair"></i> Recliner Seats</span>
                                        <span class="facility-tag"><i class="fas fa-utensils"></i> Premium Food</span>
                                        <span class="facility-tag"><i class="fas fa-parking"></i> Free Parking</span> -->
                                    </div>
                                    
                                    
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-theater-masks"></i>
                            <h3>No Theaters Found</h3>
                            <p>We currently don't have any theaters in our database. Please add theaters to see them listed here.</p>
                        </div>
                    <?php endif; ?>
                </div>
           </div>    
         

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About CineVerse</h3>
                    <p>Providing premium movie experiences since 2010. State-of-the-art technology, comfortable seating, and unforgettable cinematic journeys.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.html">Now Showing</a></li>
                        <li><a href="#">Coming Soon</a></li>
                        <li><a href="#">Special Events</a></li>
                        <li><a href="#">Membership</a></li>
                        <li><a href="#">Gift Cards</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Our Theaters</h3>
                    <ul class="footer-links">
                        <li><a href="theaters.html">New York City</a></li>
                        <li><a href="theaters.html">Los Angeles</a></li>
                        <li><a href="theaters.html">Chicago</a></li>
                        <li><a href="theaters.html">Miami</a></li>
                        <li><a href="theaters.html">San Francisco</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Newsletter</h3>
                    <p>Subscribe to get special offers and movie updates</p>
                    <form>
                        <input type="email" placeholder="Your email address" style="width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: none;">
                        <button class="btn btn-primary" style="width: 100%;">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                &copy; 2023 CineVerse Pro Cinema. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>