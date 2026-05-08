
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'classes/RealEstateDatabase.php';
include 'includes/header.php'; 
if (!isset($_SESSION['user']['userType']) || $_SESSION['user']['userType'] !== 'agent') {
    header('Location: index.php');
    exit();
}
$db = new RealEstateDatabase();
$users = $db->showUsers();
?>

<h2>Users</h2>

<?php if (!$users): ?>
    <p>No users found.</p>
<?php endif; ?>

<?php foreach ($users as $user): //display user info ?> 
    <div class="card">
        <h3><?= htmlspecialchars($user['userName']) ?></h3>
        <p><strong>ID:</strong> <?= htmlspecialchars($user['userId']) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['userName']) ?></p>
        <p><strong>Contact Info:</strong> <?= htmlspecialchars($user['contactInfo']) ?></p>
        <p><strong>User Type:</strong> $<?= htmlspecialchars($user['userType']) ?></p>
        <a href="each_user.php?id=<?= $user['userId'] ?>">View Details</a>
    </div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>