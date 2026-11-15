<?php
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

    <h1>ADD GIFT CARD</h1>

    <form action="card-list.php" method="post">

        <label for="card-name">Card Name</label>
        <input type="text" id="card-name" name="card-name" required>

        <label for="card-type">Card Type</label>
        <input type="text" id="card-type" name="card-type" required>

        <label for="card-value">Card Value</label>
        <input type="number" id="card-value" name="card-value" step="0.01" required>

        <label for="points-required">Points Required</label>
        <input type="number" id="points-required" name="points-required" required>

        <button type="submit">Add Card</button>


<?php require_once 'includes/footer.php'; ?>