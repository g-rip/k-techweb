<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_make = trim($_POST['car_make']);
    $car_model = trim($_POST['car_model']);
    $car_registration = trim($_POST['car_registration']);
    $description = trim($_POST['description']); // new
    $start_date = $_POST['start_date'];

    $errors = [];
    if (empty($car_make) || empty($car_model) || empty($car_registration) || empty($start_date)) {
        $errors[] = "All fields except description are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, car_make, car_model, car_registration, description, start_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $car_make, $car_model, $car_registration, $description, $start_date]);
        $success = "Booking submitted! The company will confirm your end date.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book a Car</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav>
    Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> |
    <a href="dashboard.php">Dashboard</a> |
    <a href="my_bookings.php">My Bookings</a> |
    <a href="logout.php">Logout</a>
</nav>
<div class="container">
<h2>Book a Car</h2>
<?php
if (!empty($errors)) { echo '<div class="error">'.implode('<br>', $errors).'</div>'; }
if (isset($success)) { echo "<div class='success'>$success</div>"; }
?>
<form method="post">
    <input type="text" name="car_make" placeholder="Car Make" required>
    <input type="text" name="car_model" placeholder="Car Model" required>
    <input type="text" name="car_registration" placeholder="Car Registration" required>
    <textarea name="description" placeholder="Describe any issues/problems with your car" rows="4"></textarea>
    <input type="date" name="start_date" required>
    <input type="submit" value="Book Car">
</form>

</div>
</body>
</html>
