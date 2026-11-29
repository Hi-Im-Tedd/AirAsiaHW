<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('customer');

require_once __DIR__ . '/includes/db.php';

$profile = getCustomerProfile($pdo, $_SESSION['user_id']);
if ($profile === []) {
    http_response_code(404);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <h1>MY CUSTOMER PROFILE</h1>

    <?php if ($profile === []): ?>
        <p role="alert">Your customer profile could not be found.</p>
    <?php else: ?>
        <?php $customer = $profile[0]; ?>
        <dl>
            <dt>First name</dt>
            <dd><?= htmlspecialchars($customer['first_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Last name</dt>
            <dd><?= htmlspecialchars($customer['last_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Username</dt>
            <dd><?= htmlspecialchars($customer['username'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <h2>Reward Accounts</h2>
        <?php
        $accounts = array_filter(
            $profile,
            static function (array $row): bool {
                return $row['account_id'] !== null;
            }
        );
        ?>
        <?php if ($accounts === []): ?>
            <p>No reward account is currently associated with your profile.</p>
        <?php else: ?>
            <?php foreach ($accounts as $account): ?>
                <dl>
                    <dt>Account type</dt>
                    <dd><?= htmlspecialchars($account['account_type'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt>Available reward points</dt>
                    <dd><?= number_format((int) $account['points_balance']) ?></dd>
                </dl>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>