<?php
session_start();
include '../config.php';
include('header.php');
// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle auction deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM auctions WHERE id=$id");
    header("Location: view-auctions.php");
    exit;
}

// Fetch auctions
$auctions = $conn->query("SELECT * FROM auctions ORDER BY end_time DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Auctions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img.thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="text-primary">All Auctions</h3>

    <table class="table table-bordered table-striped mt-4">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Start Price (₦)</th>
                <th>Current Price (₦)</th>
                <th>End Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($auctions->num_rows > 0): ?>
                <?php while ($row = $auctions->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img src="../uploads/<?= $row['image'] ?>" class="thumb" alt="Item"></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= number_format($row['start_price'], 2) ?></td>
                        <td><?= number_format($row['current_price'], 2) ?></td>
                        <td><?= $row['end_time'] ?></td>
                        <td>
                            <span class="badge <?= $row['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete this auction?')" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No auctions found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php include 'footer.php'; ?>