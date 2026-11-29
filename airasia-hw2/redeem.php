<?php
require_once __DIR__ . '/includes/authorization.php';
requireAnyRole(['customer', 'admin']);

require_once __DIR__ . '/includes/db.php';

$cardIdInput = $_GET['card_id'] ?? null;
$cardId = is_string($cardIdInput)
    ? filter_var($cardIdInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;
$giftCard = $cardId === false ? null : getGiftCard($pdo, $cardId);

if ($cardId === false) {
    http_response_code(400);
} elseif ($giftCard === null) {
    http_response_code(404);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main>
    <h1>CONFIRM GIFT CARD REDEMPTION</h1>

    <?php if ($cardId === false): ?>
        <p>A valid gift card ID is required.</p>
    <?php elseif ($giftCard === null): ?>
        <p>No gift card was found with that ID.</p>
    <?php else: ?>
        <dl>
            <dt>Gift card</dt>
            <dd><?= htmlspecialchars((string) $giftCard['card_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Card type</dt>
            <dd><?= htmlspecialchars((string) $giftCard['card_type'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Card value</dt>
            <dd>$<?= number_format((float) $giftCard['card_value'], 2) ?></dd>
            <dt>Points to redeem</dt>
            <dd><?= number_format((int) $giftCard['points_required']) ?> points</dd>
        </dl>

        <p>Do you want to redeem this gift card using your reward points?</p>
        <form action="process-redemption.php" method="post">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="card_id" value="<?= (int) $giftCard['card_id'] ?>">
            <button type="submit">Confirm Redemption</button>
            <button type="button" onclick="window.location.href='card-details.php?card_id=<?= (int) $giftCard['card_id'] ?>'">Cancel</button>
        </form>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>