<?php require_once __DIR__ . '/authorization.php'; ?>
<nav class="site-nav" aria-label="Main navigation">
    <ul>
        <li><a href="card-list.php">AirAsia Rewards</a></li>
    </ul>    
    <ul>
        <li><a href="card-list.php">Gift Card List</a></li>
        <?php if (hasRole('admin')): ?>
            <li><a href="card-add.php">Add Gift Card</a></li>
            <li><a href="cust-add.php">Add Customer</a></li>
        <?php elseif (hasRole('customer')): ?>
            <li><a href="customer-profile.php">My Profile</a></li>
        <?php endif; ?>
    </ul>
    <form action="logout.php" method="post">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Log Out</button>
    </form>
</nav>