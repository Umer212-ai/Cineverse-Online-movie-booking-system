<?php
$conn = mysqli_connect("localhost", "root", "", "eproject");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM bookings WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_booking.php?deleted=1");
        exit();
    } else {
        echo "Error deleting booking: " . mysqli_error($conn);
    }
}
?>
