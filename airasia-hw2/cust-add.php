<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('admin');

require_once __DIR__ . '/includes/db.php';

if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Method not allowed.');
}

$values = [
    'first-name' => '',
    'last-name' => '',
    'username' => '',
];
$errors = [];
$createdCustomer = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid form token.');
    }

    foreach (['first-name', 'last-name', 'username'] as $field) {
        $input = $_POST[$field] ?? null;
        $values[$field] = is_string($input) ? trim($input) : '';
        $label = ucfirst(str_replace('-', ' ', $field));

        if ($values[$field] === '') {
            $errors[$field] = 'Enter a ' . strtolower($label) . '.';
            continue;
        }

        $length = preg_match_all('/./us', $values[$field], $matches);
        if ($length === false || $length > 100) {
            $errors[$field] = $label . ' must be 100 characters or fewer.';
        }
    }

    $password = $_POST['password'] ?? null;
    if (!is_string($password) || $password === '') {
        $errors['password'] = 'Enter a password.';
    } elseif (strlen($password) > 4096) {
        $errors['password'] = 'Password must be 4096 characters or fewer.';
    }

    if (!isset($errors['username']) && customerUsernameExists($pdo, $values['username'])) {
        $errors['username'] = 'That username is already in use.';
    }

    if ($errors === []) {
        try {
            $userId = createCustomer(
                $pdo,
                $values['username'],
                $password,
                $values['first-name'],
                $values['last-name']
            );
            $createdCustomer = [
                'user_id' => $userId,
                'username' => $values['username'],
                'first_name' => $values['first-name'],
                'last_name' => $values['last-name'],
            ];
            $values = ['first-name' => '', 'last-name' => '', 'username' => ''];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (PDOException $exception) {
            if (!customerUsernameExists($pdo, $values['username'])) {
                throw $exception;
            }

            $errors['username'] = 'That username is already in use.';
        }
    }

    unset($password, $_POST['password']);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <h1>ADD CUSTOMER</h1>

    <?php if ($createdCustomer !== null): ?>
        <p role="status">Customer account created successfully.</p>
        <dl>
            <dt>First name</dt>
            <dd><?= htmlspecialchars($createdCustomer['first_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Last name</dt>
            <dd><?= htmlspecialchars($createdCustomer['last_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Username</dt>
            <dd><?= htmlspecialchars($createdCustomer['username'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Reward points</dt>
            <dd>0</dd>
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

    <form action="cust-add.php" method="post">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

        <label for="first-name">First Name</label>
        <input type="text" id="first-name" name="first-name" maxlength="100"
               value="<?= htmlspecialchars($values['first-name'], ENT_QUOTES, 'UTF-8') ?>" required>
        <?php if (isset($errors['first-name'])): ?>
            <p><?= htmlspecialchars($errors['first-name'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <label for="last-name">Last Name</label>
        <input type="text" id="last-name" name="last-name" maxlength="100"
               value="<?= htmlspecialchars($values['last-name'], ENT_QUOTES, 'UTF-8') ?>" required>
        <?php if (isset($errors['last-name'])): ?>
            <p><?= htmlspecialchars($errors['last-name'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="100"
               autocomplete="username"
               value="<?= htmlspecialchars($values['username'], ENT_QUOTES, 'UTF-8') ?>" required>
        <?php if (isset($errors['username'])): ?>
            <p><?= htmlspecialchars($errors['username'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required>
        <?php if (isset($errors['password'])): ?>
            <p><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <button type="submit">Add Customer</button>
    </form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>