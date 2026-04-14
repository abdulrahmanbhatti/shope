<?php 
require_once 'config/db.php';
require_once 'includes/header.php';

if($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $pass]);
    
    echo "<script>alert('Account created! Now login.'); window.location='login.php';</script>";
}
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h3 class="text-center">Create Account</h3>
            <form method="post">
                <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button class="btn btn-success w-100">Signup</button>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>