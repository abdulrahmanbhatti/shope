<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { height: 100%; }
        .card img { height: 180px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">E-Shop</a>
        <div>
            <a href="index.php" class="btn btn-dark">Home</a>
            <a href="cart.php" class="btn btn-dark">Cart 
                <?php 
                $count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                if($count > 0) echo "<span class='badge bg-danger'>$count</span>";
                ?>
            </a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-dark">My Orders</a>
                <a href="logout.php" class="btn btn-dark">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-dark">Login</a>
                <a href="signup.php" class="btn btn-dark">Signup</a>
            <?php endif; ?>
        </div>
    </div>
</nav>