<?php
session_start();
include 'config.php';
include 'header.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Auctions - AuctionPro</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<!-- Browse Auctions with Search -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-4 text-primary">🛒 Browse Ongoing Auctions</h2>

        <!-- Search Form -->
        <form method="GET" class="mb-4">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by title or description..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </form>

        <?php
        // Build query with search if provided
        if ($search !== '') {
            $query = $conn->prepare("SELECT * FROM auctions WHERE (title LIKE ? OR description LIKE ?) AND end_time > NOW() ORDER BY end_time ASC");
            $like = "%$search%";
            $query->bind_param("ss", $like, $like);
        } else {
            $query = $conn->prepare("SELECT * FROM auctions WHERE end_time > NOW() ORDER BY end_time ASC");
        }

        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="Auction Image" style="height: 180px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                                <p class="text-muted small"><i class="bi bi-clock"></i> Ends: <?= date('M d, Y H:i', strtotime($row['end_time'])) ?></p>
                                <p class="card-text"><?= substr(strip_tags($row['description']), 0, 80) ?>...</p>
                                <p class="text-muted small">
                                <i class="bi bi-clock"></i>
                                Ends in: <span class="countdown-timer" data-endtime="<?= $row['end_time'] ?>">Loading...</span>
                                </p>

                                <a href="login.php" class="btn btn-outline-primary w-100 mt-2">Login to Bid</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">No auctions found for your search.</div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const timers = document.querySelectorAll(".countdown-timer");

    function updateTimers() {
        timers.forEach(timer => {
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
        });
    }

    updateTimers();
    setInterval(updateTimers, 1000); // Update every second
});
</script>

</body>
</html>
<?php include 'footer.php'; ?>
