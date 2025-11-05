<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav>
    Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> |
    <a href="dashboard.php">Dashboard</a> |
    <a href="book_car.php">Book a Car</a> |
    <a href="logout.php">Logout</a>
</nav>
<div class="container">
<h2>My Bookings</h2>
<?php if (!$bookings) { echo "<p>No bookings yet.</p>"; } else { ?>
<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>Car Make</th>
    <th>Car Model</th>
    <th>Registration</th>
    <th>Description</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Status</th>
</tr>
<?php foreach ($bookings as $b) { ?>
<tr>
    <td><?php echo htmlspecialchars($b['car_make']); ?></td>
    <td><?php echo htmlspecialchars($b['car_model']); ?></td>
    <td><?php echo htmlspecialchars($b['car_registration']); ?></td>
    <td><?php echo htmlspecialchars($b['description']); ?></td>
    <td><?php echo $b['start_date']; ?></td>
    <td><?php echo $b['end_date'] ?? 'Pending'; ?></td>
    <td><?php echo ucfirst($b['status']); ?></td>
</tr>
<?php } ?>
</table>

<?php } ?>
</div>
</body>
</html>
