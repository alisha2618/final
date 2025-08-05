<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=login_required");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="path/to/your/css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Your Profile</h1>
        <p>This is a protected area of the website. Only logged-in users can see this.</p>
        <!-- Add more profile-related content here -->
    </div>
</body>
</html>