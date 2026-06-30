<?php
session_start();
$conn = mysqli_connect("localhost","root","","eproject");
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = basename($_SERVER['PHP_SELF']); // Save current page
    header("Location: Login.php");
    exit();
}
$seat_prices = [
    'GOLD' => 800,
    'PLATINUM' => 1500,
    'BOX' => 2500
];

if (isset($_POST['confirm_booking'])) {
    $user_id = $_SESSION['user_id'];

    // Get posted data
    $movie_name = mysqli_real_escape_string($conn, $_POST['movie_name']);
    $theater_name = mysqli_real_escape_string($conn, $_POST['theater_name']);
    $show_time = mysqli_real_escape_string($conn, $_POST['show_time']);
    $seat_class = mysqli_real_escape_string($conn, $_POST['seat_class']);
    $ticket_qty = (int)$_POST['ticket_qty'];
    $is_kid = isset($_POST['is_kid']) ? 1 : 0;
    $total_price = mysqli_real_escape_string($conn, $_POST['total_price']); // 🟢 GET FROM HIDDEN FIELD

    // Debug check (uncomment if needed)
    // echo "Seat Class: $seat_class<br>Show Time: $show_time<br>Total Price: $total_price"; exit();
      echo "Seat Class: $seat_class<br>";

    // Insert into DB
    $sql = "INSERT INTO bookings 
            (user_id, seat_class, ticket_qty, is_kid, total_price, booking_date, movie_name, theater_name, show_time) 
            VALUES 
            ('$user_id', '$seat_class', '$ticket_qty', '$is_kid', '$total_price', NOW(), '$movie_name', '$theater_name', '$show_time')";

    $res = mysqli_query($conn, $sql);

    if ($res) {
        echo "<script>alert('Booking confirmed!'); window.location.href='book_movie.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineBook - Movie Ticket Booking</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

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

    body {
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: var(--text);
      min-height: 100vh;
      /* padding: 20px; */
      display: flex;
      flex-direction: column;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
    }

    /* Header Styles */
/* header {
            background: rgba(15, 27, 49, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.8s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--gold);
            text-decoration: none;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            0% { text-shadow: 0 0 5px rgba(230, 57, 70, 0.8); }
            100% { text-shadow: 0 0 20px rgba(230, 57, 70, 0.8), 0 0 30px rgba(230, 57, 70, 0.6); }
        }

        .logo i {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: 0.5rem 0;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent);
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        .nav-links a:hover {
            color: var(--accent-light);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a.active {
            color: var(--gold);
        }

        .nav-links a.active::after {
            width: 100%;
            background: var(--gold);
        }

        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            box-shadow: 0 4px 15px rgba(230, 57, 70, 0.4);
        }

        .btn-primary:hover {
            background: var(--accent-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(230, 57, 70, 0.6);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--accent);
            color: var(--accent);
        }

        .btn-outline:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-3px);
        } */

  

    /* Booking Form */
    .booking-form-container {
      flex: 1;
    }

    .booking-form {
      background: var(--secondary);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .form-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .form-header h2 {
      font-size: 28px;
      color: var(--accent);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .form-header p {
      color: var(--silver);
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group.full-width {
      grid-column: span 2;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--text);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .input-group {
      position: relative;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--accent);
    }

    select, input[type="number"], input[type="text"] {
      width: 100%;
      padding: 14px 14px 14px 40px;
      border-radius: 10px;
      border: 2px solid #334155;
      background: #1e293b;
      color: var(--text);
      font-size: 16px;
      transition: all 0.3s ease;
    }

    select:focus, input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
    }

    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .checkbox-group input {
      width: 20px;
      height: 20px;
      accent-color: var(--accent);
    }

    .price-display {
      background: rgba(15, 23, 42, 0.7);
      padding: 15px;
      border-radius: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
    }

    .price-display .label {
      font-size: 18px;
      font-weight: bold;
    }

    .price-display .amount {
      font-size: 24px;
      color: var(--accent);
      font-weight: bold;
    }

    .btn_confirm {
      display: block;
      width: 100%;
      padding: 16px;
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 20px;
    }

    .btn_confirm:hover {
      background: var(--gold);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
    }

    .btn_confirm i {
      margin-right: 8px;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 30px 0;
      margin-top: auto;
      color: var(--silver);
      border-top: 1px solid #334155;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 15px;
    }

    .footer-links a {
      color: var(--silver);
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: var(--accent);
    }

    /* Responsive Design */
    @media (max-width: 900px) {
      .main-content {
        flex-direction: column;
      }
      
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .form-group.full-width {
        grid-column: span 1;
      }
    }

    @media (max-width: 600px) {
      header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .user-info {
        justify-content: center;
      }
      
      .footer-links {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>
  
  
<?php include_once 'header.php'; ?>

  <div class="container">


            
    

      <div class="booking-form-container">
        <div class="booking-form">
          <div class="form-header">
            <h2><i class="fas fa-ticket-alt"></i> Book Your Ticket</h2>
            <p>Secure your seats for an amazing cinematic experience</p>
          </div>
          
          <?php 

               $movieSql = "SELECT * FROM `movies` WHERE category = 'adult'";

               $res = mysqli_query($conn,$movieSql);

?>





          <form method="POST" action="book_movie.php">
            <div class="form-grid">
              <div class="form-group">
                <label for="movie_name"><i class="fas fa-film"></i> Select Movie</label>
                <div class="input-group">
                  <i class="fas fa-film"></i>
                  <select name="movie_name" id="movie_name" required>
                    <option value="">-- Choose Movie --</option>

                    <?php
                    
                    foreach($res as $data)
                    {
                      ?>

                      <option value="<?php echo $data['title'] ?>"><?php echo $data['title'] ?></option>
                  <?php  
                  }
                    
                    ?>
                    <!-- <option value="Inception">Inception</option>
                    <option value="The Dark Knight">The Dark Knight</option>
                    <option value="Avengers: Endgame">Avengers: Endgame</option>
                    <option value="Dune">Dune</option>
                    <option value="Mission: Impossible – The Final Reckoning">Mission: Impossible – The Final Reckoning</option>
                    <option value="Avengers: Doomsday">Avengers: Doomsday</option>
                    <option value="Karate Kid">Karate Kid</option>
                    <option value="Jurassic World Rebirth">Jurassic World Rebirth</option>
                    <option value="The VENOM 3" selected>The VENOM 3</option> -->
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="theater_name"><i class="fas fa-building"></i> Select Theater</label>
                <div class="input-group">
                  <i class="fas fa-building"></i>
                  <select name="theater_name" id="theater_name" required>
                    <option value="">-- Choose Theater --</option>

                    <?php

                    $theater_sql = "SELECT * FROM `theaters`";
                    $theater_res = mysqli_query($conn,$theater_sql);

                     foreach($theater_res as $theater_data)
                    {
                      ?>

                      <option value="<?php echo $theater_data['name'] ?>"><?php echo $theater_data['name'] ?></option>
                  <?php  
                  }
                    
                    ?>


<!-- 
                    <option value="Cineplex Downtown">Cineplex Downtown</option>
                    <option value="Starlight Cinema">Starlight Cinema</option>
                    <option value="Metro Theater" selected>Metro Theater</option>
                    <option value="Oceanview Cinema">Oceanview Cinema</option> -->
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="show_time"><i class="fas fa-clock"></i> Show Time</label>
                <div class="input-group">
                  <i class="fas fa-clock"></i>
                  <select name="show_time" id="show_time" required>
                    <option value="">-- Choose Time --</option>
                    <option value="Afternoon">Afternoon (11:00 PM)</option>
                    <option value="Night" selected>Night (12:30 PM)</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="seat_class"><i class="fas fa-couch"></i> Select Seat Class</label>
                <div class="input-group">
                  <i class="fas fa-couch"></i>
                 <select name="seat_class" id="seat_class" required onchange="calculatePrice()">
                  <option value="">-- Select Class --</option>
                  <?php foreach ($seat_prices as $class => $price): ?>
                    <option value="<?= $class ?>"><?= $class ?> (Rs <?= $price ?>)</option>
                  <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="ticket_qty"><i class="fas fa-ticket-alt"></i> Number of Tickets</label>
                <div class="input-group">
                  <i class="fas fa-ticket-alt"></i>
                  <input type="number" name="ticket_qty" id="ticket_qty" min="1" max="10" value="1" required oninput="calculatePrice()">
                </div>
              </div>

              <div class="form-group">
                <div class="checkbox-group">
                  <input type="checkbox" name="is_kid" id="is_kid" onchange="calculatePrice()">
                  <label for="is_kid"><i class="fas fa-child"></i> Kid Ticket (20% Discount)</label>
                </div>
              </div>

              <div class="form-group full-width">
                <div class="price-display">
                  <div class="label">Total Price:</div>
                  <div class="amount">$<span id="total">0.00</span></div>
                  <input type="hidden" name="total_price" id="total_price">
                </div>
              </div>
            </div>

            <button type="submit" name="confirm_booking" class="btn_confirm">
              <i class="fas fa-check-circle"></i> Confirm Booking
            </button>
          </form>
        </div>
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
  </div>

  <script>
    function calculatePrice() {
      const seatClass = document.getElementById("seat_class").value;
      const ticketQty = parseInt(document.getElementById("ticket_qty").value) || 0;
      const isKid = document.getElementById("is_kid").checked;
      
      // Prices for each seat class
      let prices = {
        <?php foreach ($seat_prices as $class => $price): ?>
          "<?= $class ?>": <?= $price ?>,
        <?php endforeach; ?>
      };
      
      let pricePerTicket = prices[seatClass] || 0;
      
      // Apply 20% discount if kid ticket is selected
      if (isKid) {
        pricePerTicket *= 0.8; // 20% discount
      }
      
      let total = pricePerTicket * ticketQty;
      
      // Update the displayed total
      document.getElementById("total").innerText = total.toFixed(2);
      document.getElementById("total_price").value = total.toFixed(2);
    }

    // Initialize the price calculation
    window.onload = calculatePrice;
  </script>
</body>
</html>