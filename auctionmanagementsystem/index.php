<?php include('header.php'); ?>
<!-- Home Page -->
<!-- Hero Section -->
<section class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="display-5 fw-semibold">Welcome to Auction Management System</h1>
        <p class="lead text-muted">Bid, win, and manage auctions seamlessly with our advanced platform.</p>
        <hr class="w-50 mx-auto my-4">
        <p class="text-muted">Join thousands of users in our exciting auctions featuring rare collectibles, art, jewelry, and more.</p>
        <a href="./bidder/auctions.php" class="btn btn-primary btn-lg mt-2">View Auctions</a>
    </div>
</section>

<!-- Features Section -->
<section class="py-4 bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <!-- Feature 1 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <i class="bi bi-gavel fs-1 text-primary mb-3"></i>
                        <h5 class="fw-bold">Live Auctions</h5>
                        <p class="text-muted">Participate in real-time bidding for exclusive items from around the world.</p>
                    </div>
                </div>
            </div>
            

            <!-- Feature 2 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <i class="bi bi-shield-lock fs-1 text-success mb-3"></i>
                        <h5 class="fw-bold">Secure Payments</h5>
                        <p class="text-muted">Our encrypted payment system ensures your transactions are always safe.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <i class="bi bi-headset fs-1 text-info mb-3"></i>
                        <h5 class="fw-bold">24/7 Support</h5>
                        <p class="text-muted">Our dedicated team is always available to assist you with any questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include 'config.php';
$latest = $conn->query("SELECT * FROM auctions WHERE end_time > NOW() ORDER BY end_time ASC LIMIT 3");
?>

<!-- Browse Preview Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="text-center text-primary mb-4">🛒 Latest Auctions</h3>

        <?php if ($latest->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($row = $latest->fetch_assoc()): ?>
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

            <div class="text-center mt-4">
                <a href="browse.php" class="btn btn-primary btn-lg">See More Auctions</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">No auctions available at the moment.</div>
        <?php endif; ?>
    </div>
</section>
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

<?php include('footer.php'); ?>