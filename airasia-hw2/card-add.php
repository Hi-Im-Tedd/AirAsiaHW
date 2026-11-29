<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('admin');

require_once __DIR__ . '/includes/db.php';

$cardName = $cardName ?? '';
$cardType = $cardType ?? '';
$cardValue = $cardValue ?? '';
$pointsRequired = $pointsRequired ?? '';
$errors = $errors ?? [];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <h1>ADD GIFT CARD</h1>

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

    <form action="includes/validation.php" method="post">
        <input type="hidden" name="form" value="add">
        <label for="card-name">Card Name</label>
        <input type="text" id="card-name" name="card-name"
               maxlength="100" value="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>" required>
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

        <button type="submit">Add Card</button>
    </form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
