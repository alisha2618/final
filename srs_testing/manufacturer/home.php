<?php
// ...existing code (session, includes, etc.)...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manufacturer Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .home-header { margin-top: 40px; margin-bottom: 30px; }
        .navbar-custom {
            margin-top: 30px; /* Add more top margin */
        }
        .navbar-nav {
            justify-content: center !important;
            width: 100%;
            display: flex;
        }
        @media (max-width: 700px) {
            .home-header { margin-top: 20px; margin-bottom: 15px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>
    <!-- Centered Navbar with margin-top -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light navbar-custom">
      <div class="container">
        <a class="navbar-brand" href="home.php">Manufacturer</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="add_product.php">Add Product</a></li>
            <li class="nav-item"><a class="nav-link" href="view_products.php">View Products</a></li>
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>
    <div class="container">
        <div class="home-header text-center">
            <h2>Welcome Manufacturer</h2>
        </div>
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="add_product.php" class="btn btn-primary w-100 py-3">Add Product</a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="view_products.php" class="btn btn-success w-100 py-3">View Products</a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="profile.php" class="btn btn-info w-100 py-3">Profile</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
