<?php
session_start();
include '../config.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch auctions where this user placed bids
$query = "
    SELECT 
        a.*, 
        MAX(b.amount) AS user_bid,
        (SELECT MAX(b2.amount) FROM bids b2 WHERE b2.auction_id = a.id) AS highest_bid,
        (SELECT u.username FROM bids b2 JOIN users u ON u.id = b2.user_id WHERE b2.auction_id = a.id ORDER BY b2.amount DESC LIMIT 1) AS highest_bidder
    FROM auctions a
    JOIN bids b ON b.auction_id = a.id
    WHERE b.user_id = ?
    GROUP BY a.id
    ORDER BY a.end_time DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .won { background-color: #e6ffed; }
    </style>
</head>
<body>
    
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Back to Dashboard</a>
       
        <span class="text-white me-3">Logged in as <?= $_SESSION['username'] ?> | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="text-primary">My Bids</h3>
    <table class="table table-bordered mt-4">
        <thead class="table-light">
            <tr>
                <th>Item</th>
                <th>Your Highest Bid (₦)</th>
                <th>Current Highest Bid (₦)</th>
                <th>End Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()):
                    $hasEnded = strtotime($row['end_time']) < time();
                    $won = $hasEnded && $row['highest_bidder'] === $_SESSION['username'];
                ?>
                    <tr class="<?= $won ? 'won' : '' ?>">
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td>₦<?= number_format($row['user_bid'], 2) ?></td>
                        <td>₦<?= number_format($row['highest_bid'], 2) ?></td>
                        <td><?= $row['end_time'] ?></td>
                        <td>
                            <?php if ($won): ?>
                                🏆 <strong>You Won!</strong>
                            <?php elseif ($hasEnded): ?>
                                <span class="text-danger">Closed</span>
                            <?php else: ?>
                                <span class="text-success">Ongoing</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No bids placed yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<script src="../js/script.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>