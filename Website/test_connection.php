<?php
require_once __DIR__ . '/config/db.php';

if (isset($pdo)) {
    echo "✅ Connected to the database successfully!";
} else {
    echo "❌ PDO not defined.";
}
?>
