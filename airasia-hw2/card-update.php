<?php
require_once __DIR__ . '/includes/db.php';

$cardId = filter_input(INPUT_GET, 'card_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$errors = [];
$updated = false;
$giftCard = null;

if ($cardId === false || $cardId === null) {
    http_response_code(400);
} else {
    $giftCard = getGiftCard($pdo, $cardId);
    if ($giftCard === null) {
        http_response_code(404);
    }
}

$cardName = (string) ($giftCard['card_name'] ?? '');
$cardType = (string) ($giftCard['card_type'] ?? '');
$cardValue = (string) ($giftCard['card_value'] ?? '');
$pointsRequired = (string) ($giftCard['points_required'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $giftCard !== null) {
    $cardName = is_string($_POST['card-name'] ?? null) ? trim($_POST['card-name']) : '';
    $cardType = is_string($_POST['card-type'] ?? null) ? $_POST['card-type'] : '';
    $cardValue = is_string($_POST['card-value'] ?? null) ? trim($_POST['card-value']) : '';
    $pointsRequired = is_string($_POST['points-required'] ?? null)
        ? trim($_POST['points-required'])
        : '';

    if ($cardName === '') {
        $errors['card-name'] = 'Enter a card name.';
    }

    if (!in_array($cardType, ['E-Gift Card', 'Physical Card'], true)) {
        $errors['card-type'] = 'Choose either E-Gift Card or Physical Card.';
    }

    if (
        !preg_match('/^(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/', $cardValue)
        || !is_finite((float) $cardValue)
        || (float) $cardValue <= 0
    ) {
        $errors['card-value'] = 'Enter a card value greater than zero with no more than two decimal places.';
    }

    $points = filter_var($pointsRequired, FILTER_VALIDATE_INT);
    if ($points === false || $points < 0) {
        $errors['points-required'] = 'Enter a whole number of points that is zero or greater.';
    }

    if ($errors === []) {
        updateGiftCard($pdo, $cardId, $cardName, $cardType, (float) $cardValue, $points);
        $giftCard = getGiftCard($pdo, $cardId);
        $cardName = (string) $giftCard['card_name'];
        $cardType = (string) $giftCard['card_type'];
        $cardValue = (string) $giftCard['card_value'];
        $pointsRequired = (string) $giftCard['points_required'];
        $updated = true;
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <h1>UPDATE GIFT CARD</h1>

    <?php if ($cardId === false || $cardId === null): ?>
        <p>A valid gift card ID is required.</p>
    <?php elseif ($giftCard === null): ?>
        <p>No gift card was found with that ID.</p>
    <?php else: ?>
        <?php if ($updated): ?>
            <p role="status">Gift card updated successfully.</p>
            <dl class="gift-card-details-list">
                <dt>Card name</dt>
                <dd><?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Card type</dt>
                <dd><?= htmlspecialchars($cardType, ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Card value</dt>
                <dd>$<?= number_format((float) $cardValue, 2) ?></dd>
                <dt>Points required</dt>
                <dd><?= number_format((int) $pointsRequired) ?> points</dd>
            </dl>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div role="alert" aria-labelledby="validation-errors-heading">
                <h2 id="validation-errors-heading">Please correct the following:</h2>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="card-update.php?card_id=<?= (int) $cardId ?>" method="post">
            <label for="card-name">Card Name</label>
            <input type="text" id="card-name" name="card-name"
                   value="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['card-name'])): ?>
                <p><?= htmlspecialchars($errors['card-name'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <label for="card-type">Card Type</label>
            <select id="card-type" name="card-type" required>
                <option value="">Select a card type</option>
                <option value="E-Gift Card" <?= $cardType === 'E-Gift Card' ? 'selected' : '' ?>>E-Gift Card</option>
                <option value="Physical Card" <?= $cardType === 'Physical Card' ? 'selected' : '' ?>>Physical Card</option>
            </select>
            <?php if (isset($errors['card-type'])): ?>
                <p><?= htmlspecialchars($errors['card-type'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <label for="card-value">Card Value</label>
            <input type="number" id="card-value" name="card-value" min="0.01" step="0.01"
                   value="<?= htmlspecialchars($cardValue, ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['card-value'])): ?>
                <p><?= htmlspecialchars($errors['card-value'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <label for="points-required">Points Required</label>
            <input type="number" id="points-required" name="points-required" min="0" step="1"
                   value="<?= htmlspecialchars($pointsRequired, ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if (isset($errors['points-required'])): ?>
                <p><?= htmlspecialchars($errors['points-required'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <button type="submit">Update Card</button>
        </form>
    <?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
