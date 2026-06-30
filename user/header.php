  <header>
        <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-film"></i>
                CineVerse Pro
            </a>
            <ul class="nav-links d-flex list-unstyled mb-0">
                <li><a href="index.php" class = "nav-link">Home</a></li>
                <li><a href="theaters.php" class="nav-link">Theaters</a></li>
                <li><a href="book_movie.php" class="nav-link">Booking</a></li>
                <li><a href="reviews.php" class="nav-link ">Reviews</a></li>
            </ul>
            <div class="nav-actions  d-flex gap-2">

            <?php 
                if(!isset($_SESSION['user_id'])):
                    ?>
                    <a href="Login.php"><button class="btn btn-outline">Login</button></a>
                <!-- <button  class="btn btn-outline" id="login-btn">Login</button> -->
                <a href="register.php"><button class="btn btn-primary">Register</button></a>
              <?php
                else:
                    ?>
                <a href="logout.php"><button class="btn btn-primary">Logout</button></a>

            <?php
            endif;
            ?>
                 
            </div>
        </nav>
    </header>