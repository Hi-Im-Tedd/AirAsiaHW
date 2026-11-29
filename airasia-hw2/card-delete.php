<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('admin');

require_once __DIR__ . '/includes/db.php';

$cardId = filter_input(INPUT_GET, 'card_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$giftCard = null;
$error = null;

if ($cardId === false || $cardId === null) {
    http_response_code(400);
} else {
    $giftCard = getGiftCard($pdo, $cardId);
    if ($giftCard === null) {
        http_response_code(404);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $confirmed = is_string($_POST['confirm_delete'] ?? null)
            && $_POST['confirm_delete'] === 'yes';

        if ($confirmed) {
            if (deleteGiftCard($pdo, $cardId)) {
                header('Location: card-list.php');
                exit;
            }

            $giftCard = null;
            http_response_code(404);
        } else {
            $error = 'Confirm deletion using the confirmation button, or cancel to keep this gift card.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

<main class="gift-card-delete-page">
    <h1>DELETE GIFT CARD</h1>

    <?php if ($cardId === false || $cardId === null): ?>
        <p>A valid gift card ID is required.</p>
    <?php elseif ($giftCard === null): ?>
        <p>No gift card was found with that ID.</p>
    <?php else: ?>
        <p>Are you sure you want to permanently delete this gift card?</p>

        <dl class="gift-card-details-list">
            <dt>Card name</dt>
            <dd><?= htmlspecialchars((string) $giftCard['card_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Card ID</dt>
            <dd><?= (int) $giftCard['card_id'] ?></dd>
            <dt>Card type</dt>
            <dd><?= htmlspecialchars((string) $giftCard['card_type'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Card value</dt>
            <dd>$<?= number_format((float) $giftCard['card_value'], 2) ?></dd>
            <dt>Points required</dt>
            <dd><?= number_format((int) $giftCard['points_required']) ?> points</dd>
        </dl>

        <?php if ($error !== null): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="card-delete.php?card_id=<?= (int) $cardId ?>" method="post">
            <button type="submit" name="confirm_delete" value="yes">Confirm Delete</button>
            <button type="button"
                    onclick="window.location.href='card-details.php?card_id=<?= (int) $cardId ?>'">
                Cancel
            </button>
        </form>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>