<?php
require_once 'classes/RealEstateDatabase.php';
$db = new RealEstateDatabase();

$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = $db->getUserDetails($userId);
?>
<?php include 'includes/header.php'; ?>
<h2>User Details</h2>

<?php if (!$user): ?>
    <p class="error">User not found.</p>
<?php else: ?>
    <div class="card">
        <h3><?= htmlspecialchars($user['userName']) ?></h3>
        <p><strong>ID:</strong> <?= htmlspecialchars($user['userId']) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['userName']) ?></p>
        <p><strong>Contact Info:</strong> <?= htmlspecialchars($user['contactInfo']) ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($user['userType']) ?></p>
        <p><strong>Inquiry:</strong> $<?= htmlspecialchars($user['message']) ?></p>
        <p><strong>Transaction:</strong> <?= htmlspecialchars($user['transactionType']) ?></p>
        <p><strong>Property Name:</strong> <?= htmlspecialchars($user['title']) ?></p>
        <p><strong>Transaction Date:</strong> $<?= htmlspecialchars($user['transactionDate']) ?></p>
        <p><strong>Transaction Amount:</strong> <?= htmlspecialchars($user['amount']) ?></p>
    </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
