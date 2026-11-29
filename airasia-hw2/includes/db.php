<?php
$databasePath = dirname(__DIR__) . '/database/rewards.db';

$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

function getGiftCards(PDO $pdo): array
{
    $statement = $pdo->query(
        'SELECT card_id, card_name, card_type, card_value, points_required
         FROM giftcard
         ORDER BY card_name'
    );

    return $statement->fetchAll();
}

function getGiftCard(PDO $pdo, int $cardId): ?array
{
    $statement = $pdo->prepare(
        'SELECT card_id, card_name, card_type, card_value, points_required
         FROM giftcard
         WHERE card_id = :card_id'
    );
    $statement->execute(['card_id' => $cardId]);
    $giftCard = $statement->fetch();

    return $giftCard === false ? null : $giftCard;
}

function insertGiftCard(
    PDO $pdo,
    string $cardName,
    string $cardType,
    float $cardValue,
    int $pointsRequired
): int {
    $statement = $pdo->prepare(
        'INSERT INTO giftcard (card_name, card_type, card_value, points_required)
         VALUES (:card_name, :card_type, :card_value, :points_required)'
    );
    $statement->execute([
        'card_name' => $cardName,
        'card_type' => $cardType,
        'card_value' => $cardValue,
        'points_required' => $pointsRequired,
    ]);

    return (int) $pdo->lastInsertId();
}

function updateGiftCard(
    PDO $pdo,
    int $cardId,
    string $cardName,
    string $cardType,
    float $cardValue,
    int $pointsRequired
): bool {
    $statement = $pdo->prepare(
        'UPDATE giftcard
         SET card_name = :card_name,
             card_type = :card_type,
             card_value = :card_value,
             points_required = :points_required
         WHERE card_id = :card_id'
    );
    $statement->execute([
        'card_id' => $cardId,
        'card_name' => $cardName,
        'card_type' => $cardType,
        'card_value' => $cardValue,
        'points_required' => $pointsRequired,
    ]);

    return $statement->rowCount() > 0;
}

function deleteGiftCard(PDO $pdo, int $cardId): bool
{
    $statement = $pdo->prepare(
        'DELETE FROM giftcard
         WHERE card_id = :card_id'
    );
    $statement->execute(['card_id' => $cardId]);

    return $statement->rowCount() > 0;
}

function customerUsernameExists(PDO $pdo, string $username): bool
{
    $statement = $pdo->prepare(
        'SELECT 1
         FROM user
         WHERE username = :username
         LIMIT 1'
    );
    $statement->execute(['username' => $username]);

    return $statement->fetchColumn() !== false;
}

function createCustomer(
    PDO $pdo,
    string $username,
    string $password,
    string $firstName,
    string $lastName
): int {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    if ($passwordHash === false) {
        throw new RuntimeException('Unable to hash the customer password.');
    }

    $pdo->beginTransaction();

    try {
        $userStatement = $pdo->prepare(
            'INSERT INTO user (username, password, first_name, last_name, role)
             VALUES (:username, :password, :first_name, :last_name, :role)'
        );
        $userStatement->execute([
            'username' => $username,
            'password' => $passwordHash,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'role' => 'Customer',
        ]);
        $userId = (int) $pdo->lastInsertId();

        $accountStatement = $pdo->prepare(
            'INSERT INTO account (user_id, account_type, points_balance)
             VALUES (:user_id, :account_type, :points_balance)'
        );
        $accountStatement->execute([
            'user_id' => $userId,
            'account_type' => 'Customer',
            'points_balance' => 0,
        ]);

        $pdo->commit();
        return $userId;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function getCustomerProfile(PDO $pdo, int $userId): array
{
    $statement = $pdo->prepare(
        'SELECT u.user_id, u.username, u.first_name, u.last_name,
                a.account_id, a.account_type, a.points_balance
         FROM user AS u
         LEFT JOIN account AS a ON a.user_id = u.user_id
         WHERE u.user_id = :user_id
           AND LOWER(u.role) = :role
         ORDER BY a.account_id'
    );
    $statement->execute([
        'user_id' => $userId,
        'role' => 'customer',
    ]);

    return $statement->fetchAll();
}
