<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config.php';
// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_id'], $_POST['new_status'])) {
    $payment_id = intval($_POST['payment_id']);
    $new_status = $_POST['new_status'] === 'refunded' ? 'refunded' : 'completed';

    $update = $conn->prepare("UPDATE payments SET status = ? WHERE id = ?");
    $update->bind_param("si", $new_status, $payment_id);
    if ($update->execute()) {
        $success_message = "✅ Payment status updated successfully.";
    }
}


// Fetch all completed payments with user and auction info
$sql = "
    SELECT p.*, u.username, a.title 
    FROM payments p
    INNER JOIN users u ON p.user_id = u.id
    INNER JOIN auctions a ON p.auction_id = a.id
    ORDER BY p.payment_time DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Payments - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'header.php'; ?>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
        <span class="text-white me-3">Logged in as Admin | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container">
    <h3 class="text-primary mb-4"><i class="bi bi-cash-stack"></i> All Payments</h3>
    <?php if (isset($success_message)): ?>
    <div class="alert alert-success"><?= $success_message ?></div>
<?php endif; ?>


    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Bidder</th>
                        <th>Auction</th>
                        <th>Amount (₦)</th>
                        <th>Payment Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sn = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $sn++ ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= number_format($row['amount'], 2) ?></td>
                            <td><?= date('M d, Y H:i', strtotime($row['payment_time'])) ?></td>
                            
                            <td>
    <form method="POST" class="d-flex align-items-center gap-2">
        <input type="hidden" name="payment_id" value="<?= $row['id'] ?>">
        <select name="new_status" class="form-select form-select-sm" style="width: auto;">
            <option value="completed" <?= $row['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
            <option value="refunded" <?= $row['status'] === 'refunded' ? 'selected' : '' ?>>Refunded</option>
            <option> 
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
        <a href="view-receipt.php?payment_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success">
    <i class="bi bi-printer"></i> View Receipt
</a>
    </form>
</td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No payments have been made yet.</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
