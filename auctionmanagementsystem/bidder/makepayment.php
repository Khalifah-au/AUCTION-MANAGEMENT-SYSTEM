<?php
session_start();
include '../config.php';
include('header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['auction_id'])) {
    echo "<div class='alert alert-danger'>Invalid request.</div>";
    exit;
}

$auctionId = intval($_GET['auction_id']);
$userId = $_SESSION['user_id'];

// Get winning bid for this auction
$sql = "
    SELECT a.title, b.amount AS winning_bid, p.status AS payment_status
    FROM auctions a
    JOIN bids b ON a.id = b.auction_id
    LEFT JOIN payments p ON a.id = p.auction_id AND p.user_id = b.user_id
    WHERE a.id = ? AND b.user_id = ? AND b.amount = (
        SELECT MAX(amount) FROM bids WHERE auction_id = ?
    )
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $auctionId, $userId, $auctionId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-warning'>You did not win this auction.</div>";
    exit;
}

$auction = $result->fetch_assoc();

if ($auction['payment_status'] === 'paid') {
    echo "<div class='alert alert-info'>Payment already made for this auction.</div>";
    echo "<a href='receipt.php?auction_id=$auctionId' class='btn btn-primary'>View Receipt</a>";
    exit;
}

// Simulate payment success
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $auction['winning_bid'];
    $payment_time = date('Y-m-d H:i:s');

    // Insert or update payment
    $conn->query("DELETE FROM payments WHERE user_id = $userId AND auction_id = $auctionId");

    $insert = $conn->prepare("INSERT INTO payments (user_id, auction_id, amount, payment_time, status) VALUES (?, ?, ?, ?, 'paid')");
    $insert->bind_param("iids", $userId, $auctionId, $amount, $payment_time);
    $insert->execute();

    echo "<script>window.location.href = 'receipt.php?auction_id=$auctionId&paid=1';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3 class="text-success">Make Payment for: <?= htmlspecialchars($auction['title']) ?></h3>
    <p>Winning Bid: <strong>₦<?= number_format($auction['winning_bid'], 2) ?></strong></p>

    <form method="POST">
        <button type="submit" class="btn btn-primary">Confirm Payment</button>
        <a href="won.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
<?php include('footer.php'); ?>
