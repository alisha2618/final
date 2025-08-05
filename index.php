<?php
session_start();
// ...existing code...
?>

<?php if(isset($_SESSION['user_id'])): ?>
    <a href="products.php" class="btn btn-success">View Products</a>
<?php endif; ?>

<!-- ...existing code... -->