<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AuctionPro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Optional: Your custom CSS -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Optional Top Bar -->
<div class="bg-light py-1 border-bottom">
    <div class="container d-flex justify-content-between small">
        <span><i class="bi bi-telephone"></i> +234 800 000 0000</span>
        <span><i class="bi bi-envelope"></i> support@auctionpro.com</span>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
      <a href="index.php" class="text-decoration-none">
  <h2 class="text-white">
    <i class="fas fa-gavel text-white"></i> AuctionPro
  </h2>
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="bidder/auctions.php" class="nav-link">Auctions</a></li>
                

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a href="http://localhost/auction-management-system/admin/dashboard.php" class="nav-link">Admin Panel</a></li>
                    <?php elseif ($_SESSION['role'] === 'bidder'): ?>
                        <li class="nav-item"><a href="./bidder/my-bids.php" class="nav-link">My Bids</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a href="./logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                <?php endif; ?>
               
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>
