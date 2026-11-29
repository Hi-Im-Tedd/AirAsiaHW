<?php
require_once __DIR__ . '/includes/authorization.php';
requireAnyRole(['customer', 'admin']);

require_once __DIR__ . '/includes/db.php';
$giftCards = getGiftCards($pdo);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <h1>GIFT CARDS</h1>

    <main class="gift-card-list">
        <?php if (hasRole('admin')): ?>
            <button type="button" onclick="window.location.href='card-add.php'">Add New Card</button>
            <button type="button" onclick="window.location.href='cust-add.php'">Add New Customer</button>
        <?php endif; ?>

        <?php if ($giftCards === []): ?>
            <p>No gift cards are available.</p>
        <?php else: ?>
            <?php foreach ($giftCards as $giftCard): ?>
                <?php
                $cardId = (int) $giftCard['card_id'];
                $cardName = (string) $giftCard['card_name'];
                $detailsUrl = 'card-details.php?card_id=' . $cardId;
                ?>
                <article class="gift-card">
                    <a href="<?= htmlspecialchars($detailsUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <img src="images/Gift Card.jpg"
                             alt="<?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>">
                    </a>
                    <div class="gift-card-details">
                        <h2>
                            <a href="<?= htmlspecialchars($detailsUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <p>Points required: <?= number_format((int) $giftCard['points_required']) ?> points</p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>