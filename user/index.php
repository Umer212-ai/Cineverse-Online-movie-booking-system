<?php

session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineVerse Pro | Premium Movie Experience</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  

    <?php include_once 'header.php'; ?>


    <div class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Experience Movies Like Never Before</h1>
                <p>Book tickets for the latest blockbusters, watch trailers, and choose your perfect showtime. Premium cinema experience with state-of-the-art technology.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary">Book Tickets</button>
                    <button class="btn btn-outline">View Showtimes</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title text-center mb-4">Now Showing</h2>

        <?php
$conn = new mysqli("localhost", "root", "", "eproject");
if ($conn->connect_error) 
    die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM movies WHERE category = 'adult' ORDER BY created_at DESC";
$result = $conn->query($sql);

echo '<div class="movie-grid">';
$delay = 1;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trailer = str_replace("watch?v=", "embed/", $row['trailer_url']);

        echo '<div class="movie-card" style="--delay: ' . $delay++ . '">';
        echo '<div class="ribbon">HOT</div>';
        echo '<div class="release-tag">Just Released</div>';

        echo '<div class="movie-poster">
                <img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['title']) . '">
                <div class="play-trailer" data-video="' . htmlspecialchars($trailer) . '">
                    <i class="fas fa-play"></i>
                </div>
              </div>';

        echo '<div class="movie-info">
                <div class="movie-title">
                    <span>' . htmlspecialchars($row['title']) . '</span>
                    <div class="movie-rating">
                        <i class="fas fa-star"></i>' . htmlspecialchars($row['rating']) . '
                    </div>
                </div>';

        // Genre & Duration line
        echo '<div class="movie-meta">
                <span>' . htmlspecialchars($row['genre']) . '</span>
                <span>' . htmlspecialchars($row['duration']) . '</span>
              </div>';

        // Description next
        echo '<p class="movie-description">' . htmlspecialchars($row['description']) . '</p>';

        // Showtimes at the end
        echo '<div class="showtimes">
                <div class="time-slot">' . htmlspecialchars($row['time_slot_1']) . '</div>
                <div class="time-slot">' . htmlspecialchars($row['time_slot_2']) . '</div>
              </div>';

        echo '</div>'; // close movie-info
        echo '</div>'; // close movie-card
    }
} else {
    echo "<p>No movies found.</p>";
}
echo '</div>';
$conn->close();
?>





    
<div class="container">
  <h2 class="section-title text-center mt-5 mb-4">🎈 Kids Collection</h2>

  <?php
  $conn = new mysqli("localhost", "root", "", "eproject");
  if ($conn->connect_error) 
      die("Connection failed: " . $conn->connect_error);

  $sql = "SELECT * FROM movies WHERE category='kid' ORDER BY created_at DESC LIMIT 6";
  $result = $conn->query($sql);

  echo '<div class="movie-grid">'; // SAME CLASS as adult

  $delay = 1;
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          $trailer = str_replace("watch?v=", "embed/", $row['trailer_url']);

          echo '<div class="movie-card" style="--delay: ' . $delay++ . '">';
          echo '<div class="ribbon">KIDS</div>';
          echo '<div class="release-tag">For Kids</div>';

          echo '<div class="movie-poster">
                  <img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['title']) . '">
                  <div class="play-trailer" data-video="' . htmlspecialchars($trailer) . '">
                      <i class="fas fa-play"></i>
                  </div>
                </div>';

          echo '<div class="movie-info">
                  <div class="movie-title">
                      <span>' . htmlspecialchars($row['title']) . '</span>
                      <div class="movie-rating">
                          <i class="fas fa-star"></i>' . htmlspecialchars($row['rating']) . '
                      </div>
                  </div>';

          echo '<div class="movie-meta">
                  <span>' . htmlspecialchars($row['genre']) . '</span>
                  <span>' . htmlspecialchars($row['duration']) . '</span>
                </div>';

          echo '<p class="movie-description">' . htmlspecialchars($row['description']) . '</p>';

          echo '<div class="showtimes">
                  <div class="time-slot">' . htmlspecialchars($row['time_slot_1']) . '</div>
                  <div class="time-slot">' . htmlspecialchars($row['time_slot_2']) . '</div>
                </div>';

          echo '</div>'; // movie-info
          echo '</div>'; // movie-card
      }
  } else {
      echo "<p class='text-center'>No kid-friendly movies found.</p>";
  }
  echo '</div>'; // close movie-grid
  $conn->close();
  ?>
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
    </footer>    <!-- Trailer Modal -->
    <div class="modal" id="trailerModal">
        <div class="modal-content">
            <span class="close-modal"><i class="fas fa-times"></i></span>
            <div class="video-container">
                <iframe id="trailerVideo" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- traler model 2 -->
<!-- <div id="trailerModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <iframe id="trailerVideo" width="100%" height="400" frameborder="0" allowfullscreen></iframe>
    </div>
</div> -->

    <!-- login page -->
    <section class="section" id="login-section" style="display: none;">
        <h2 class="section-title">Login to Your Account</h2>
        <div class="form-container">
            <form id="login-form">
                <div class="form-group">
                    <label for="login-email">Email Address</label>
                    <input type="email" id="login-email" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                </div>
                <p style="text-align: center; margin-top: 1rem;">
                    Don't have an account? <a href="#" id="show-register">Register here</a>
                </p>
            </form>
        </div>
    </section>

    <script src="../assets/script.js"></script>
</body>
</html>