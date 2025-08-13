<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';
include('header.php');

// Fetch stats
$users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'bidder'")->fetch_assoc()['total'];
$active = $conn->query("SELECT COUNT(*) AS total FROM auctions WHERE end_time > NOW()")->fetch_assoc()['total'];
$completed = $conn->query("SELECT COUNT(*) AS total FROM auctions WHERE end_time <= NOW()")->fetch_assoc()['total'];
$bids = $conn->query("SELECT MAX(amount) AS max_bid FROM bids")->fetch_assoc()['max_bid'] ?? 0;
?>
<?php
// Fetch total payment received
$balanceQuery = $conn->query("SELECT SUM(amount) AS total FROM payments WHERE status = 'completed'");
$balanceRow = $balanceQuery->fetch_assoc();
$totalBalance = $balanceRow['total'] ?? 0.00;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Panel</span>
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
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-dark"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="add-auction.php" class="nav-link text-dark"><i class="bi bi-plus-circle"></i> Add Auction</a></li>
                <li class="nav-item"><a href="view-auctions.php" class="nav-link text-dark"><i class="bi bi-card-list"></i> View Auctions</a></li>
                <li class="nav-item"><a href="view-users.php" class="nav-link text-dark"><i class="bi bi-people-fill"></i> View Users</a></li>
                <li class="nav-item"><a href="payments.php" class="nav-link text-dark"><i class="bi bi-credit-card"></i> Payments</a></li>
                <li class="nav-item"><a href="completed-auctions.php" class="nav-link text-dark"><i class="bi bi-check-circle"></i> Completed Auctions</a></li>
                <li class="nav-item"><a href="admin_register.php" class="nav-link text-dark"><i class="bi bi-person-plus"></i> Add Admin</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="mb-4 text-primary">Dashboard Overview</h3>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Bidders</h5>
                            <p class="card-text fs-4"><?= $users ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Active Auctions</h5>
                            <p class="card-text fs-4"><?= $active ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Completed</h5>
                            <p class="card-text fs-4"><?= $completed ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-dark">
                        <div class="card-body">
                            <h5 class="card-title">Highest Bid</h5>
                            <p class="card-text fs-4">₦<?= number_format($bids, 2) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
    <div class="card border-success shadow-sm">
        <div class="card-body text-center">
            <h5 class="card-title text-success"><i class="bi bi-wallet2"></i> Total Payments Received</h5>
            <h3 class="fw-bold text-success">₦<?= number_format($totalBalance, 2) ?></h3>
        </div>
    </div>
</div>

            </div>
            

            <!-- Optional quick links -->
            <div class="mt-5">
                <a href="add-auction.php" class="btn btn-outline-primary me-2"><i class="bi bi-plus-circle"></i> Add New Auction</a>
                <a href="view-auctions.php" class="btn btn-outline-secondary"><i class="bi bi-list"></i> Manage Auctions</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
