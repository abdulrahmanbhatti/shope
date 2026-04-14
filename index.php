<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Add to cart
if(isset($_POST['add'])) {
    $id = (int)$_POST['id'];
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    echo "<script>alert('Added to cart!');</script>";
}
?>

<div class="container mt-4">
    <h1 class="text-center mb-4">Our Products</h1>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM products");
        while($row = $stmt->fetch()):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="<?= $row['image'] ?>" class="card-img-top" alt="">
                <div class="card-body">
                    <h5><?= $row['name'] ?></h5>
                    <p>Rs. <?= $row['price'] ?></p>
                    <p class="small"><?= $row['description'] ?></p>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button name="add" class="btn btn-primary w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>