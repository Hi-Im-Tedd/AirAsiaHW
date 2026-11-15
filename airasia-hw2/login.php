<?php
require_once 'includes/header.php';
?>

    <h1>LOGIN</h1>

    <form action="card-list.php" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit">Login</button>
    </form>

<?php require_once 'includes/footer.php'; ?>
