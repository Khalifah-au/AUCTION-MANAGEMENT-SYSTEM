<?php
session_start();
include '../config.php';
include('header.php');

// Must be a logged-in bidder
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}

// Get auction ID
$auction_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($auction_id <= 0) {
    die("Invalid auction ID.");
}

// Fetch auction details
$auction = $conn->query("SELECT * FROM auctions WHERE id = $auction_id")->fetch_assoc();
if (!$auction) {
    die("Auction not found.");
}

// Check if auction has ended
$now = date('Y-m-d H:i:s');
$ended = $auction['end_time'] < $now;

// Handle bid submission
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$ended) {
    $amount = floatval($_POST['amount']);
    $user_id = $_SESSION['user_id'];

    if ($amount <= $auction['current_price']) {
        $message = "<div class='alert alert-danger'>Your bid must be higher than ₦" . number_format($auction['current_price'], 2) . "</div>";
    } else {
        // Insert bid
        $stmt = $conn->prepare("INSERT INTO bids (auction_id, user_id, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $auction_id, $user_id, $amount);
        $stmt->execute();

        // Update auction current_price
        $conn->query("UPDATE auctions SET current_price = $amount WHERE id = $auction_id");

        $message = "<div class='alert alert-success'>Bid placed successfully!</div>";

        // Refresh auction data
        $auction = $conn->query("SELECT * FROM auctions WHERE id = $auction_id")->fetch_assoc();
    }
}

// Get highest bidder
$highest = $conn->query("
    SELECT u.username, b.amount
    FROM bids b 
    JOIN users u ON b.user_id = u.id
    WHERE b.auction_id = $auction_id
    ORDER BY b.amount DESC LIMIT 1
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($auction['title']) ?> | Auction Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .auction-img {
            max-height: 350px;
            object-fit: cover;
            width: 100%;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="auctions.php">Back to Auctions</a>
        <span class="text-white me-3">Logged in as <?= $_SESSION['username'] ?> | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-md-6">
            <img src="../uploads/<?= $auction['image'] ?>" class="auction-img img-thumbnail" alt="<?= htmlspecialchars($auction['title']) ?>">
        </div>
        <div class="col-md-6">
            <h3 class="text-primary"><?= htmlspecialchars($auction['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($auction['description'])) ?></p>
            <p><strong>Starting Price:</strong> ₦<?= number_format($auction['start_price'], 2) ?></p>
            <p><strong>Current Highest Bid:</strong> ₦<?= number_format($auction['current_price'], 2) ?></p>
           <p><strong>Time Left:</strong> 
            <span class="countdown-timer text-danger fs-5" data-endtime="<?= $auction['end_time'] ?>">Loading...</span>
            </p>
            <small class="text-muted">(Ends on <?= date('M d, Y H:i', strtotime($auction['end_time'])) ?>)</small>

            <p>
                <strong>Highest Bidder:</strong>
                <?= $highest ? htmlspecialchars($highest['username']) . " (₦" . number_format($highest['amount'], 2) . ")" : "No bids yet" ?>
            </p>

            <?php if ($ended): ?>
                <div class="alert alert-warning mt-3">⏰ This auction has ended.</div>
            <?php else: ?>
                <?= $message ?>
                <form method="post" class="mt-4">
                    <div class="mb-3">
                        <label>Enter Your Bid (₦)</label>
                        <input type="number" name="amount" step="0.01" min="<?= $auction['current_price'] + 0.01 ?>" required class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Place Bid</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
<?php if (!$ended): ?>
    checkAuctionEnd(<?= $auction_id ?>, <?= $_SESSION['user_id'] ?>);
<?php endif; ?>
</script>
<script>
function checkAuctionEnd(auctionId, userId) {
    setInterval(() => {
        fetch(`check_auction_status.php?auction_id=${auctionId}&user_id=${userId}`)
            .then(res => res.json())
            .then(data => {
                if (data.ended && data.winner) {
                    if (data.winner === data.user) {
                        alert("🎉 Congratulations! You won this auction.");
                    } else {
                        alert("⏰ Auction ended. You didn't win this time.");
                    }
                    location.reload(); // or disable bid form
                }
            });
    }, 10000); // Check every 10 seconds
}
</script>
<script src="../js/script.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const timer = document.querySelector(".countdown-timer");

    if (timer) {
        function updateTimer() {
            const endTime = new Date(timer.getAttribute("data-endtime")).getTime();
            const now = new Date().getTime();
            const diff = endTime - now;

            if (diff <= 0) {
                timer.textContent = "Auction ended";
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s left`;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }
});
// Connect to WebSocket server
const socket = new WebSocket('ws://localhost:8080');

socket.addEventListener('open', () => {
    console.log('Connected to WebSocket server');
});

// Listen for messages
socket.addEventListener('message', (event) => {
    const data = JSON.parse(event.data);

    if (data.type === 'auction-ended') {
        alert(`Auction "${data.title}" has ended!`);
        // Optionally refresh or disable bid form
    }

    if (data.type === 'new-bid') {
        const auctionId = data.auction_id;
        const newAmount = data.amount;

        // Update UI dynamically
        document.getElementById(`bid-amount-${auctionId}`).textContent = "₦" + newAmount;
    }
});

</script>

</body>
</html>
<?php include 'footer.php'; ?>