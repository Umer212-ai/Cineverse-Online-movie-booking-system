<?php
$conn = mysqli_connect("localhost", "root", "", "eproject");

// Check if ID is passed
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM theaters WHERE id = '$id'");
    $row = mysqli_fetch_assoc($res);
}

// Handle update form submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    // Handle image upload if new image selected
    if ($_FILES['image']['name']) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = '../admin/uploads/' . $image_name;

        move_uploaded_file($image_tmp, $image_path);
        $image_url = 'admin/uploads/' . $image_name;

        $update = "UPDATE theaters SET name = '$name', location = '$location', description = '$description', image_url = '$image_url' WHERE id = $id";
    } else {
        // No image uploaded, keep the old one
        $update = "UPDATE theaters SET name = '$name', location = '$location', description = '$description' WHERE id = $id";
    }

    if (mysqli_query($conn, $update)) {
        header("Location: view_all_theaters.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - AdminPro</title>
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

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, var(--primary), var(--secondary));
  color: var(--text);
  padding: 40px;
}

.container {
  max-width: 680px;
  margin: auto;
  background: var(--secondary);
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
  position: relative;
  overflow: hidden;
}

.container::before {
  content: "";
  position: absolute;
  top: -60px;
  right: -60px;
  width: 150px;
  height: 150px;
  background: var(--accent);
  border-radius: 50%;
  opacity: 0.2;
  z-index: 0;
}

.container::after {
  content: "";
  position: absolute;
  bottom: -60px;
  left: -60px;
  width: 150px;
  height: 150px;
  background: var(--gold);
  border-radius: 50%;
  opacity: 0.2;
  z-index: 0;
}

h2 {
  text-align: center;
  margin-bottom: 30px;
  color: var(--gold);
  font-size: 30px;
  position: relative;
  z-index: 1;
}

label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: var(--text);
  z-index: 1;
  position: relative;
}

input[type="text"],
input[type="file"],
textarea {
  width: 100%;
  padding: 14px 16px;
  margin-bottom: 22px;
  border: 2px solid transparent;
  border-radius: 10px;
  background: linear-gradient(145deg, #dce3eb, #ffffff);
  color: #000;
  font-size: 15px;
  transition: all 0.3s ease;
  box-shadow: inset 1px 1px 5px rgba(0, 0, 0, 0.1);
}

input[type="text"]:focus,
textarea:focus {
  outline: none;
  border-color: var(--accent-light);
  background-color: #fff;
  box-shadow: 0 0 0 3px rgba(255, 90, 103, 0.3);
}

input[type="file"] {
  background: var(--light);
  cursor: pointer;
  color: #333;
  border: 1px dashed var(--accent-light);
  font-weight: 500;
}

input::placeholder,
textarea::placeholder {
  color: #888;
  font-style: italic;
}


.poster {
  text-align: center;
  margin: 25px 0;
  z-index: 1;
  position: relative;
}

.poster img {
  max-width: 200px;
  border-radius: 10px;
  border: 3px solid var(--accent-light);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.5);
}

.btn {
  background: linear-gradient(to right, var(--accent), var(--accent-light));
  color: white;
  padding: 14px;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  width: 100%;
  font-size: 16px;
  cursor: pointer;
  z-index: 1;
  position: relative;
  transition: all 0.3s ease;
}

.btn:hover {
  background: var(--gold);
  color: var(--primary);
}

.btn i {
  margin-right: 6px;
}


  </style>
</head>
  <div class="container">
    <h2><i class="fas fa-film"></i> Edit Movie</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Title</label>
      <input type="text" name="title" value="<?= $row['name'] ?>" required>
       
       <label>Location</label>
      <input type="text" name="location" value="<?= $row['location'] ?>" required>

       <label>Description</label>
      <textarea name="description" required><?= $row['location'] ?></textarea>

      <!-- <label>Rating</label>
      <input type="text" name="description" value="<?= $row['description'] ?>" required> -->

      <label>Trailer URL</label>
      <input type="text" name="image_url" value="<?= $row['image_url'] ?>" required>

      <label>Change Poster Image</label>
      <input type="file" name="image">

      <div class="poster">
        <strong>Current Poster:</strong><br>
        <img src="uploads/<?= $row['image_url'] ?>" alt="Movie Poster">
      </div>

      <button type="submit" name="update" class="btn">
        <i class="fas fa-save"></i> Update Movie
      </button>
    </form>
  </div>
    <script>
        // Seat prices
        const seatPrices = {
            'Gold': 50,
            'Platinum': 45,
            'Box': 40
        };
        
        // Initialize price calculation
        window.onload = function() {
            calculatePrice();
        };
        
        function calculatePrice() {
            const seatClass = document.getElementById('seatClass').value;
            const ticketQty = parseInt(document.getElementById('ticketQty').value) || 0;
            const isKid = document.getElementById('isKid').checked;
            
            const basePricePerTicket = seatPrices[seatClass] || 0;
            const basePrice = basePricePerTicket * ticketQty;
            
            let discount = 0;
            let totalPrice = basePrice;
            
            if (isKid) {
                discount = basePrice * 0.2;
                totalPrice = basePrice - discount;
            }
            
            // Update price display
            document.getElementById('basePrice').textContent = '$' + basePrice.toFixed(2);
            document.getElementById('discountAmount').textContent = isKid ? '-$' + discount.toFixed(2) : '$0.00';
            document.getElementById('totalPrice').textContent = '$' + totalPrice.toFixed(2);
        }
    </script>
</body>
</html>