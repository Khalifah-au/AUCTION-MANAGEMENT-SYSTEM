<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';
include('header.php');
// Stats
$user_id = $_SESSION['user_id'];
$total_bids = $conn->query("SELECT COUNT(*) AS total FROM bids WHERE user_id = $user_id")->fetch_assoc()['total'];
$auctions_won = $conn->query("SELECT COUNT(DISTINCT auction_id) AS total FROM bids 
    WHERE user_id = $user_id AND auction_id IN 
    (SELECT id FROM auctions WHERE end_time <= NOW())")->fetch_assoc()['total'];
$active_auctions = $conn->query("SELECT COUNT(*) AS total FROM auctions WHERE end_time > NOW()")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bidder Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand">Bidder Panel</span>
        <span class="text-white">
            Welcome, <?= $_SESSION['username'] ?> |
            <a href="../logout.php" class="btn btn-sm btn-light">Logout</a>
        </span>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 bg-light p-3">
            <h5 class="text-primary">Navigation</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-dark"><i class="bi bi-house"></i> Dashboard</a></li>
                <li class="nav-item"><a href="auctions.php" class="nav-link text-dark"><i class="bi bi-search"></i> Browse Auctions</a></li>
                <li class="nav-item"><a href="my-bids.php" class="nav-link text-dark"><i class="bi bi-clock-history"></i> My Bids</a></li>
                <li class="nav-item"><a href="won.php" class="nav-link text-dark"><i class="bi bi-trophy"></i> Auctions Won</a></li>
                <li class="nav-item"><a href="profile.php" class="nav-link text-dark"><i class="bi bi-person"></i> Profile</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="mb-4 text-primary">My Dashboard</h3>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Total Bids</h5>
                            <p class="card-text fs-4"><?= $total_bids ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Auctions Won</h5>
                            <p class="card-text fs-4"><?= $auctions_won ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Active Auctions</h5>
                            <p class="card-text fs-4"><?= $active_auctions ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-5">
                <a href="auctions.php" class="btn btn-outline-primary me-2"><i class="bi bi-search"></i> Browse Auctions</a>
                <a href="my-bids.php" class="btn btn-outline-secondary"><i class="bi bi-clock-history"></i> View My Bids</a>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
