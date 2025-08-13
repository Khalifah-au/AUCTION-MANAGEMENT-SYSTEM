<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';

if (!isset($_GET['payment_id'])) {
    die("Payment ID not provided.");
}

$payment_id = intval($_GET['payment_id']);

$stmt = $conn->prepare("
    SELECT p.*, a.title AS auction_title, u.username, u.email
    FROM payments p
    JOIN auctions a ON p.auction_id = a.id
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No receipt found.");
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .receipt-box {
            max-width: 700px;
            margin: auto;
            padding: 40px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
            font-size: 16px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="receipt-box bg-white mt-5">
        <div class="receipt-body">
        <div class="text-center mb-3">
            <h4><i class="bi bi-gavel"></i> Admin Copy: AuctionPro Payment Receipt</h4>
            <p class="mb-1">123 Auction Pro, Abuja, Nigeria</p>
            <p class="text-muted small">support@auctionpro.com</p>
        </div>
        <hr>
        <p><strong>Bidder:</strong> <?= htmlspecialchars($data['username']) ?> (<?= htmlspecialchars($data['email']) ?>)</p>
        <p><strong>Auction:</strong> <?= htmlspecialchars($data['auction_title']) ?></p>
        <p><strong>Amount Paid:</strong> ₦<?= number_format($data['amount'], 2) ?></p>
        <p><strong>Payment Date:</strong> <?= date('M d, Y H:i', strtotime($data['payment_time'])) ?></p>
        <p><strong>Status:</strong>
            <span class="badge bg-<?= $data['status'] === 'refunded' ? 'warning' : 'success' ?>">
                <?= ucfirst($data['status']) ?>
            </span>
        </p>
        <p><strong>Reference:</strong> #RCPT-<?= str_pad($data['id'], 6, '0', STR_PAD_LEFT) ?></p>
        <hr>
        <div class="text-center">
            <button class="btn btn-primary" onclick="window.print()">🖨️ Print Receipt</button>
            <a href="payments.php" class="btn btn-secondary">← Back to Payments</a>
        </div>
    </div>
</body>
</html>
