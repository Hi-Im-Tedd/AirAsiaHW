<?php
require_once __DIR__ . '/includes/authorization.php';
requireAnyRole(['customer', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid form token.');
}

$cardIdInput = $_POST['card_id'] ?? null;
$cardId = is_string($cardIdInput)
    ? filter_var($cardIdInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;

if ($cardId === false) {
    http_response_code(400);
    exit('A valid gift card ID is required.');
}

require_once __DIR__ . '/includes/db.php';
$result = redeemGiftCard($pdo, $_SESSION['user_id'], $cardId);

if ($result['status'] === 'not_found') {
    http_response_code(404);
} elseif ($result['status'] === 'no_account') {
    http_response_code(404);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <?php if ($result['status'] === 'success'): ?>
        <h1>REDEMPTION SUCCESSFUL</h1>
        <p role="status">
            You redeemed
            <?= htmlspecialchars((string) $result['gift_card']['card_name'], ENT_QUOTES, 'UTF-8') ?>.
        </p>
        <p>
            Your updated available balance is
            <?= number_format((int) $result['points_balance']) ?> points.
        </p>
        <p><a href="card-list.php">Return to gift cards</a></p>
    <?php elseif ($result['status'] === 'insufficient_points'): ?>
        <h1>REDEMPTION NOT COMPLETED</h1>
        <p role="alert">
            You do not have enough available points to redeem
            <?= htmlspecialchars((string) $result['gift_card']['card_name'], ENT_QUOTES, 'UTF-8') ?>.
            Your current balance is <?= number_format((int) $result['points_balance']) ?> points.
        </p>
        <p><a href="card-details.php?card_id=<?= (int) $result['gift_card']['card_id'] ?>">Return to gift card details</a></p>
    <?php elseif ($result['status'] === 'not_found'): ?>
        <h1>GIFT CARD NOT FOUND</h1>
        <p role="alert">This gift card is no longer available.</p>
        <p><a href="card-list.php">Return to gift cards</a></p>
    <?php else: ?>
        <h1>REDEMPTION UNAVAILABLE</h1>
        <p role="alert">No reward account is associated with your customer profile.</p>
        <p><a href="customer-profile.php">View your profile</a></p>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>