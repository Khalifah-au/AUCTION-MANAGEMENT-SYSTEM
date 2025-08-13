<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bidder') {
    header("Location: ../login.php");
    exit;
}

include '../config.php';
include 'header.php';

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch user info
$stmt = $conn->prepare("SELECT name, username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);

    // Update basic details
    $update = $conn->prepare("UPDATE users SET name = ?, username = ?, email = ? WHERE id = ?");
    $update->bind_param("sssi", $name, $username, $email, $user_id);

    if ($update->execute()) {
        $message = "<div class='alert alert-success'>Profile updated successfully.</div>";
        $_SESSION['username'] = $username;
    } else {
        $message = "<div class='alert alert-danger'>Error updating profile.</div>";
    }

    // Change password if provided
    if (!empty($_POST['new_password'])) {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $pwUpdate = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $pwUpdate->bind_param("si", $hashed, $user_id);
            $pwUpdate->execute();
            $message .= "<div class='alert alert-info'>Password changed successfully.</div>";
        } else {
            $message .= "<div class='alert alert-warning'>Passwords do not match.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">  
        <a class="navbar-brand" href="dashboard.php">Back to Dashboard</a>
       
        <span class="text-white me-3">Logged in as <?= $_SESSION['username'] ?> | <a href="../logout.php" class="btn btn-sm btn-light">Logout</a></span>
    </div>
</nav>

<div class="container py-5">
    <h3 class="text-primary mb-4">👤 My Profile</h3>

    <?= $message ?>

    <form method="POST">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <hr class="my-4">

        <h5 class="mb-3">🔒 Change Password</h5>
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" minlength="6">
        </div>
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" minlength="6">
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
