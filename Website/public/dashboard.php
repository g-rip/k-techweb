<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav>
    Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> |
    <a href="book_car.php">Book a Car</a> |
    <a href="my_bookings.php">My Bookings</a> |
    <a href="logout.php">Logout</a>
</nav>
<div class="container">
<h2>Dashboard</h2>
<p>Use the navigation above to book a car or check your bookings.</p>
</div>
</body>
</html>
