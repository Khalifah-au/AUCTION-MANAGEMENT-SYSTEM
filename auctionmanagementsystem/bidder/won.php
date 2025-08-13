<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';

$user_id = $_SESSION['user_id'];

// Get all auctions where user placed the highest bid and auction has ended
$sql = "
    SELECT a.id, a.title, a.image, a.end_time, MAX(b.amount) AS final_bid
    FROM auctions a
    INNER JOIN bids b ON a.id = b.auction_id
    WHERE a.end_time <= NOW()
      AND b.user_id = ?
      AND b.amount = (
          SELECT MAX(amount) FROM bids WHERE auction_id = a.id
      )
    GROUP BY a.id, a.title, a.image, a.end_time
    ORDER BY a.end_time DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Auctions Won</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'header.php'; ?>
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">  
        <a class="navbar-brand" href="dashboard.php">Back to Dashboard</a>
        <span class="text-white me-3">Logged in as <?= $_SESSION['username'] ?> | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container py-5">
    <h3 class="text-primary mb-4">🏆 Auctions You've Won</h3>

    <?php if ($result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                $now = time();
                $end_time = strtotime($row['end_time']);
                $expiry_time = $end_time + 86400; // 24 hours
                $time_left = $expiry_time - $now;
                $payment_available = $time_left > 0;
                ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <img src="../uploads/<?= $row['image'] ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="Auction Image">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="mb-2"><strong>Final Bid:</strong> ₦<?= number_format($row['final_bid'], 2) ?></p>
                            <p class="mb-1 text-muted"><i class="bi bi-clock"></i> Ended: <?= date('M d, Y H:i', $end_time) ?></p>

                            <?php if ($payment_available): ?>
                                <p class="text-danger mb-2"><strong>⏳ Time left to pay:</strong>
                                    <span class="payment-timer" data-expiry="<?= date('Y-m-d H:i:s', $expiry_time) ?>">Loading...</span>
                                </p>
                                <a href="payment.php?auction_id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Make Payment</a>
                            <?php else: ?>
                                <div class="alert alert-danger p-1 mt-2 small">❌ Payment time expired.</div>
                            <?php endif; ?>

                            <span class="badge bg-success mt-2">You Won</span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">You have not won any auctions yet. Keep bidding and good luck!</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Countdown Timer Script -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const timers = document.querySelectorAll(".payment-timer");

    function updateCountdowns() {
        timers.forEach(timer => {
            const expiryTime = new Date(timer.getAttribute("data-expiry")).getTime();
            const now = new Date().getTime();
            const diff = expiryTime - now;

            if (diff <= 0) {
                timer.textContent = "00:00:00 (Expired)";
                const btn = timer.closest(".card-body").querySelector("a.btn-success");
                if (btn) btn.remove();
                return;
            }

            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.textContent = `${hours.toString().padStart(2, '0')}h ${minutes.toString().padStart(2, '0')}m ${seconds.toString().padStart(2, '0')}s left`;
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>
</body>
</html>
