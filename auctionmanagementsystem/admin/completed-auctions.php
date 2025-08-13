<?php
session_start();
include '../config.php';
include('header.php');

// Ensure admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ✅ Step 1: Auto-update auctions that ended
$conn->query("UPDATE auctions SET status = 'completed' WHERE end_time <= NOW() AND status = 'active'");

// ✅ Step 2: Fetch completed auctions with winner & bid details
$query = "
    SELECT 
        a.id,
        a.title,
        a.image,
        a.start_price,
        a.end_time,
        a.start_time,
        MAX(b.amount) AS highest_bid,
        COUNT(b.id) AS total_bids,
        (
            SELECT u.username 
            FROM bids b2 
            JOIN users u ON b2.user_id = u.id 
            WHERE b2.auction_id = a.id 
            ORDER BY b2.amount DESC 
            LIMIT 1
        ) AS winner
    FROM auctions a
    LEFT JOIN bids b ON b.auction_id = a.id
    WHERE a.status = 'completed'
    GROUP BY a.id
    ORDER BY a.end_time DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Completed Auctions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img.thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; }
        table th, table td { vertical-align: middle; font-size: 14px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="text-primary">Completed Auctions</h3>

    <table class="table table-bordered mt-4">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Start Price (₦)</th>
                <th>Highest Bid (₦)</th>
                <th>Total Bids</th>
                <th>Winner</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img src="../uploads/<?= htmlspecialchars($row['image']) ?>" class="thumb" alt=""></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td>₦<?= number_format($row['start_price'], 2) ?></td>
                        <td>₦<?= number_format($row['highest_bid'] ?? 0, 2) ?></td>
                        <td><?= $row['total_bids'] ?? 0 ?></td>
                        <td><?= $row['winner'] ?? 'N/A' ?></td>
                        <td><?= date("M d, Y g:i A", strtotime($row['start_time'])) ?></td>
                        <td><?= date("M d, Y g:i A", strtotime($row['end_time'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" class="text-center">No completed auctions yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php include 'footer.php'; ?>
