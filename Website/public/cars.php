<?php
require_once __DIR__ . '/../config/db.php'; // ✅ This loads $pdo

// Optional: test output to confirm $pdo is working
if (!isset($pdo)) {
    die("Database not connected.");
}

include __DIR__ . '/../includes/header.php';

// Run query
$stmt = $pdo->query("SELECT * FROM cars WHERE status = 'available'");
$cars = $stmt->fetchAll();
?>

<h2>Available Cars</h2>

<div>
<?php foreach ($cars as $car): ?>
  <div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <img src="<?= $car['image'] ?>" width="150"><br>
    <strong><?= $car['name'] ?> (<?= $car['model'] ?>)</strong><br>
    Price: $<?= $car['price_per_day'] ?>/day<br>
    <a href="book_car.php?car_id=<?= $car['id'] ?>">Book Now</a>
  </div>
<?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
