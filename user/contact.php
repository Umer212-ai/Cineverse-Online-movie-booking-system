<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - CineVerse Pro</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/style.css"> <!-- Use your existing CSS file -->
  <style>
    body {
      background: linear-gradient(135deg, var(--primary), #0a1426);
      color: var(--text);
      padding-top: 80px;
    }

    .contact-container {
      max-width: 1000px;
      margin: 2rem auto;
      padding: 2rem;
      background: var(--secondary);
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    .contact-container h2 {
      color: var(--gold);
      margin-bottom: 1rem;
      text-align: center;
    }

    .contact-container p {
      text-align: center;
      color: var(--text-secondary);
      margin-bottom: 2rem;
    }

    form {
      display: grid;
      gap: 1.5rem;
    }

    input, textarea {
      width: 100%;
      padding: 15px;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.1);
      color: var(--text);
      font-size: 1rem;
    }

    textarea {
      resize: vertical;
      height: 150px;
    }

    .btn-submit {
      background: var(--accent);
      color: white;
      border: none;
      padding: 15px;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-submit:hover {
      background: var(--accent-light);
      transform: translateY(-3px);
    }

    .contact-info {
      text-align: center;
      margin-top: 2rem;
    }

    .contact-info i {
      color: var(--gold);
      margin-right: 10px;
    }

    @media (max-width: 600px) {
      .contact-container {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>

<!-- Header -->
<header>
  <nav class="navbar">
    <a href="index.php" class="logo">
      <i class="fas fa-film"></i>
      CineVerse Pro
    </a>
    <ul class="nav-links d-flex list-unstyled mb-0">
      <li><a href="index.php" class="nav-link">Home</a></li>
      <li><a href="theaters.php" class="nav-link">Theaters</a></li>
      <li><a href="Kid-Movies.html" class="nav-link">Kid Movies</a></li>
      <li><a href="book_movie.php" class="nav-link">Booking</a></li>
      <li><a href="reviews.php" class="nav-link">Reviews</a></li>
    </ul>
    <div class="nav-actions d-flex gap-2">
      <a href="Login.php"><button class="btn btn-outline">Login</button></a>
      <a href="register.php"><button class="btn btn-primary">Register</button></a>
    </div>
  </nav>
</header>

<!-- Contact Form Section -->
<div class="contact-container">
  <h2><i class="fas fa-envelope"></i> Contact Us</h2>
  <p>Have questions, suggestions, or need help? Fill the form below and we’ll get back to you!</p>
  <form action="send_message.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit" class="btn-submit">Send Message</button>
  </form>

  <div class="contact-info">
    <p><i class="fas fa-map-marker-alt"></i> CineVerse HQ, New York City, NY</p>
    <p><i class="fas fa-phone"></i> +1 (123) 456-7890</p>
    <p><i class="fas fa-envelope"></i> support@cineversepro.com</p>
  </div>
</div>

</body>
</html>
