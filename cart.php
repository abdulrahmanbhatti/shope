<?php 
require_once 'config/db.php';
require_once 'includes/header.php';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Remove item
if(isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
}

// Calculate total
$total = 0;
$items = [];
if(!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $q = str_repeat('?,', count($ids)-1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($q)");
    $stmt->execute($ids);
    while($p = $stmt->fetch()) {
        $qty = $_SESSION['cart'][$p['id']];
        $sub = $p['price'] * $qty;
        $total += $sub;
        $items[] = ['product'=>$p, 'qty'=>$qty, 'sub'=>$sub];
    }
}
?>

<div class="container mt-4">
    <h2>Your Cart</h2>
    
    <?php if(empty($items)): ?>
        <p>Cart is empty. <a href="index.php">Go shopping</a></p>
    <?php else: ?>
        <table class="table table-bordered">
            <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th></tr>
            <?php foreach($items as $i): ?>
            <tr>
                <td><?= $i['product']['name'] ?></td>
                <td>Rs. <?= $i['product']['price'] ?></td>
                <td><?= $i['qty'] ?></td>
                <td>Rs. <?= $i['sub'] ?></td>
                <td><a href="cart.php?remove=<?= $i['product']['id'] ?>" class="btn btn-danger btn-sm">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <h4>Total: Rs. <?= $total ?></h4>
        <a href="checkout.php" class="btn btn-success">Checkout</a>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>