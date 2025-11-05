<?php


session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admins only.");
}


session_start();
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';

// Admin check (replace with real auth)
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admins only.");
}

// Handle confirm/decline
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['booking_id'];
    $action = $_POST['action'];
    $end_date = $_POST['end_date'] ?? null;

    if ($action === 'confirm' && $end_date) {
        $stmt = $pdo->prepare("UPDATE bookings SET status='confirmed', end_date=? WHERE id=?");
        $stmt->execute([$end_date, $id]);
    } elseif ($action === 'decline') {
        $stmt = $pdo->prepare("UPDATE bookings SET status='declined' WHERE id=?");
        $stmt->execute([$id]);
    }
}

// Fetch pending bookings
$stmt = $pdo->query("SELECT b.*, u.name FROM bookings b JOIN users u ON b.user_id=u.id WHERE status='pending'");
$bookings = $stmt->fetchAll();
?>

<h2>Admin Panel - Pending Bookings</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Car</th>
        <th>Registration</th>
        <th>Start Date</th>
        <th>Action</th>
    </tr>
    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['name']) ?></td>
        <td><?= htmlspecialchars($b['car_make'].' '.$b['car_model']) ?></td>
        <td><?= htmlspecialchars($b['car_registration']) ?></td>
        <td><?= $b['start_date'] ?></td>
        <td>
            <form method="post">
                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                End Date: <input type="date" name="end_date" required>
                <button type="submit" name="action" value="confirm">Confirm</button>
                <button type="submit" name="action" value="decline">Decline</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
