<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';

$user_id = $_SESSION['user_id'];
$auction_id = isset($_GET['auction_id']) ? intval($_GET['auction_id']) : 0;

// Fetch auction and bid info
$stmt = $conn->prepare("
    SELECT a.id, a.title, a.end_time, MAX(b.amount) AS final_bid
    FROM auctions a
    JOIN bids b ON a.id = b.auction_id
    WHERE a.id = ? AND b.user_id = ?
      AND b.amount = (SELECT MAX(amount) FROM bids WHERE auction_id = a.id)
    GROUP BY a.id
");
$stmt->bind_param("ii", $auction_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Unauthorized or invalid auction.");
}
$row = $result->fetch_assoc();

// Check for previous payment
$check = $conn->prepare("SELECT * FROM payments WHERE auction_id = ? AND user_id = ?");
$check->bind_param("ii", $auction_id, $user_id);
$check->execute();
$paid = $check->get_result()->num_rows > 0;

// Handle payment confirmation
$redirect = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_payment']) && !$paid) {
    $amount = $row['final_bid'];
    $insert = $conn->prepare("INSERT INTO payments (user_id, auction_id, amount, status) VALUES (?, ?, ?, 'completed')");
    $insert->bind_param("iid", $user_id, $auction_id, $amount);
    $insert->execute();
    $redirect = true; // We'll trigger JavaScript to redirect after loading
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #loadingScreen {
            display: none;
            position: fixed;
            z-index: 9999;
            background-color: rgba(255,255,255,0.9);
            top: 0; left: 0;
            width: 100%; height: 100%;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">

<div id="loadingScreen">
    <div>
        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;"></div>
        <p class="mt-3 fs-5 text-success">Confirming payment... please wait</p>
    </div>
</div>

<?php if (!$redirect): ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Confirm Payment for <?= htmlspecialchars($row['title']) ?></h5>
                </div>
                <div class="card-body">
                    <p><strong>Final Bid:</strong> ₦<?= number_format($row['final_bid'], 2) ?></p>
                    <p><strong>Auction Ended:</strong> <?= date('M d, Y H:i', strtotime($row['end_time'])) ?></p>
                    
                    <?php if ($paid): ?>
                        <div class="alert alert-success">✅ You have already paid for this auction.</div>
                        <a href="receipt.php?auction_id=<?= $auction_id ?>" class="btn btn-outline-success w-100">View Receipt</a>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="make_payment" value="1">
                            <button type="submit" class="btn btn-success w-100">Confirm & Pay</button>
                            <a href="won.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<script>
    document.getElementById("loadingScreen").style.display = "flex";
    setTimeout(() => {
        window.location.href = "receipt.php?auction_id=<?= $auction_id ?>";
    }, 3000);
</script>
<?php endif; ?>

</body>
</html>
