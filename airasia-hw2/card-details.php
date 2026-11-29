<?php
require_once __DIR__ . '/includes/authorization.php';
requireAnyRole(['customer', 'admin']);

require_once __DIR__ . '/includes/db.php';

$cardId = filter_input(INPUT_GET, 'card_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$giftCard = null;

if ($cardId === false || $cardId === null) {
    http_response_code(400);
} else {
    $giftCard = getGiftCard($pdo, $cardId);
    if ($giftCard === null) {
        http_response_code(404);
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main class="gift-card-details-page">
    <h1>GIFT CARD DETAILS</h1>

    <?php if ($cardId === false || $cardId === null): ?>
        <p>A valid gift card ID is required.</p>
    <?php elseif ($giftCard === null): ?>
        <p>No gift card was found with that ID.</p>
    <?php else: ?>
        <?php $cardName = (string) $giftCard['card_name']; ?>
        <?php if (hasRole('admin')): ?>
            <div class="gift-card-actions">
                <button type="button"
                        onclick="window.location.href='card-update.php?card_id=<?= (int) $giftCard['card_id'] ?>'">
                    Update Gift Card
                </button>
                <button type="button"
                        onclick="window.location.href='card-delete.php?card_id=<?= (int) $giftCard['card_id'] ?>'">
                    Delete Gift Card
                </button>
            </div>
        <?php endif; ?>
        <?php if (hasRole('customer', 'admin')): ?>
            <form action="redeem.php" method="get" class="gift-card-actions">
                <input type="hidden" name="card_id" value="<?= (int) $giftCard['card_id'] ?>">
                <button type="submit">Redeem Gift Card</button>
            </form>
        <?php endif; ?>

        <dl class="gift-card-details-list">
            <dt class="visually-hidden">Gift card image</dt>
            <dd class="gift-card-image">
                <img src="images/Gift Card.jpg"
                     alt="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>">
            </dd>

            <dt class="visually-hidden">Card name</dt>
            <dd class="gift-card-name-value">
                <?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>
            </dd>

            <dt>Card ID</dt>
            <dd><?= (int) $giftCard['card_id'] ?></dd>

            <dt>Card type</dt>
            <dd><?= htmlspecialchars((string) $giftCard['card_type'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt>Card value</dt>
            <dd>$<?= number_format((float) $giftCard['card_value'], 2) ?></dd>

            <dt>Points required</dt>
            <dd><?= number_format((int) $giftCard['points_required']) ?> points</dd>
        </dl>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
