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
