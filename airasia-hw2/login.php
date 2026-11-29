<?php
require_once __DIR__ . '/includes/header.php';
?>

    <h1>LOGIN</h1>

    <?php if (($_GET['error'] ?? '') === '1'): ?>
        <p role="alert">Invalid username or password.</p>
    <?php endif; ?>

    <form action="authenticate.php" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit">Login</button>
    </form>

<?php require_once 'includes/footer.php'; ?>
