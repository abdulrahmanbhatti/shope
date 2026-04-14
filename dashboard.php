<?php 
require_once 'config/db.php';
require_once 'includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>My Orders</h2>
    <?php if(empty($orders)): ?>
        <p>No orders yet.</p>
    <?php else: foreach($orders as $o): ?>
        <div class="card mb-3">
            <div class="card-header">
                Order #<?= $o['id'] ?> - Rs. <?= $o['total_price'] ?> - <?= $o['created_at'] ?>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>