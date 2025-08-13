<?php
session_start();
include '../config.php';
include('header.php');
// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_price = $_POST['start_price'];
    $end_time = $_POST['end_time'];
    

    // Handle image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($tmp_name, $target);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO auctions (title, description, image, start_price, current_price, end_time) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdds", $title, $description, $image, $start_price, $start_price, $end_time);

    if ($stmt->execute()) {
        $message = "Auction item added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Auction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="text-primary">Add New Auction</h3>
    
    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Item Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Price (₦)</label>
            <input type="number" name="start_price" class="form-control" required step="0.01" min="0">
        </div>

        <div class="mb-3">
           <label for="end_time">Auction End Time</label>
            <input type="datetime-local" name="end_time" id="end_time" class="form-control" required>

        </div>

        <div class="mb-3">
            <label class="form-label">Upload Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-success">Add Auction</button>
    </form>
</div>
</body>
</html>
<?php include 'footer.php'; ?>
