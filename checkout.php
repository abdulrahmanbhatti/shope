<?php 
require_once 'config/db.php';
require_once 'includes/header.php';

if(!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

if(isset($_POST['place'])) {
    $total = 0;
    $ids = array_keys($_SESSION['cart']);
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN (" . str_repeat('?,', count($ids)-1) . "?)");
    $stmt->execute($ids);
    while($p = $stmt->fetch()) {
        $total += $p['price'] * $_SESSION['cart'][$p['id']];
    }
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $total]);
    $order_id = $pdo->lastInsertId();
    
    $stmt2 = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    foreach($_SESSION['cart'] as $pid => $qty) {
        $stmt2->execute([$order_id, $pid, $qty]);
    }
    
    unset($_SESSION['cart']);
    echo "<div class='alert alert-success text-center mt-5'><h3>Order Placed Successfully! Order ID: #$order_id</h3></div>";
} else {
?>
<div class="container mt-4">
    <h2>Checkout</h2>
    <form method="post">
        <button name="place" class="btn btn-lg btn-success">Place Order (Cash on Delivery)</button>
    </form>
</div>
<?php } ?>

<?php require_once 'includes/footer.php'; ?>