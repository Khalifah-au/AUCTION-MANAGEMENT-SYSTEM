<?php
session_start();
include '../config.php';
include('header.php');

// Allow only logged-in bidders
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}

// Search logic
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM auctions WHERE status = 'active' AND title LIKE ? ORDER BY end_time ASC");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM auctions WHERE status = 'active' ORDER BY end_time ASC");
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Auctions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card img {
            height: 200px;
            object-fit: cover;
        }
        .card {
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="auctions.php">Auction Marketplace</a>
        <a class="navbar-brand" href="dashboard.php">Dashboard</a>
        <span class="text-white me-3">Welcome, <?= $_SESSION['username'] ?> | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container">
    <form class="input-group mb-4" method="get">
        <input type="text" name="search" class="form-control" placeholder="Search auctions..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-primary">Search</button>
    </form>

    <div class="row g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($auction = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="../uploads/<?= $auction['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($auction['title']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($auction['title']) ?></h5>
                            <p class="card-text">
                                Current Bid: <strong>₦<?= number_format($auction['current_price'], 2) ?></strong><br>
                                Ends: <?= date("d M Y, h:i A", strtotime($auction['end_time'])) ?>
                            </p>
                            <a href="auction-details.php?id=<?= $auction['id'] ?>" class="btn btn-primary w-100">View & Bid</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted text-center">No active auctions found.</p>
        <?php endif; ?>
    </div>
</div>
<script src="../js/script.js"></script>
<script>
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