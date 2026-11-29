<?php

function validateCardName($input): array
{
    $cardName = is_string($input) ? trim($input) : '';
    $error = null;

    if ($cardName === '') {
        $error = 'Enter a card name.';
    } else {
        $matches = [];
        $nameLength = preg_match_all('/./us', $cardName, $matches);
        if ($nameLength === false) {
            $error = 'Enter a valid card name.';
        } elseif ($nameLength > 100) {
            $error = 'Card name must be 100 characters or fewer.';
        }
    }

    return ['value' => $cardName, 'error' => $error];
}

function validateCardType($input): array
{
    $cardType = is_string($input) ? $input : '';
    $error = in_array($cardType, ['E-Gift Card', 'Physical Card'], true)
        ? null
        : 'Choose either E-Gift Card or Physical Card.';

    return ['value' => $cardType, 'error' => $error];
}

function validateCardValue($input): array
{
    $cardValue = is_string($input) ? trim($input) : '';
    $isValid = preg_match('/^(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/', $cardValue)
        && is_finite((float) $cardValue)
        && (float) $cardValue > 0;
    $error = $isValid
        ? null
        : 'Enter a card value greater than zero with no more than two decimal places.';

    return ['value' => $cardValue, 'error' => $error];
}

function validatePoints($input): array
{
    $pointsRequired = is_string($input) ? trim($input) : '';
    $points = filter_var($pointsRequired, FILTER_VALIDATE_INT);
    $isValid = $points !== false && $points >= 0;

    return [
        'value' => $pointsRequired,
        'points' => $isValid ? $points : null,
        'error' => $isValid
            ? null
            : 'Enter a whole number of points that is zero or greater.',
    ];
}

function validateGiftCardSubmission(array $input): array
{
    $cardName = validateCardName($input['card-name'] ?? null);
    $cardType = validateCardType($input['card-type'] ?? null);
    $cardValue = validateCardValue($input['card-value'] ?? null);
    $pointsRequired = validatePoints($input['points-required'] ?? null);
    $errors = [];

    if ($cardName['error'] !== null) {
        $errors['card-name'] = $cardName['error'];
    }

    if ($cardType['error'] !== null) {
        $errors['card-type'] = $cardType['error'];
    }

    if ($cardValue['error'] !== null) {
        $errors['card-value'] = $cardValue['error'];
    }

    if ($pointsRequired['error'] !== null) {
        $errors['points-required'] = $pointsRequired['error'];
    }

    return [
        'values' => [
            'card-name' => $cardName['value'],
            'card-type' => $cardType['value'],
            'card-value' => $cardValue['value'],
            'points-required' => $pointsRequired['value'],
            'points' => $pointsRequired['points'],
        ],
        'errors' => $errors,
    ];
}

function submitGiftCard(PDO $pdo, string $form, ?int $cardId, array $values): void
{
    if ($form === 'add') {
        insertGiftCard(
            $pdo,
            $values['card-name'],
            $values['card-type'],
            (float) $values['card-value'],
            $values['points']
        );
        return;
    }

    if ($form === 'update' && $cardId !== null) {
        updateGiftCard(
            $pdo,
            $cardId,
            $values['card-name'],
            $values['card-type'],
            (float) $values['card-value'],
            $values['points']
        );
        return;
    }

    throw new InvalidArgumentException('Cannot submit an unsupported gift card operation.');
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    require_once __DIR__ . '/authorization.php';
    requireRole('admin', '../login.php');

    require_once __DIR__ . '/db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }

    $form = is_string($_POST['form'] ?? null) ? $_POST['form'] : '';
    if (!in_array($form, ['add', 'update'], true)) {
        http_response_code(400);
        exit('Invalid form submission.');
    }

    $cardId = null;
    if ($form === 'update') {
        $cardId = filter_var($_POST['card-id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($cardId === false) {
            http_response_code(400);
            exit('A valid gift card ID is required.');
        }

        if (getGiftCard($pdo, $cardId) === null) {
            http_response_code(404);
            exit('No gift card was found with that ID.');
        }
    }

    $validation = validateGiftCardSubmission($_POST);
    $values = $validation['values'];
    $errors = $validation['errors'];

    if ($errors !== []) {
        $cardName = $values['card-name'];
        $cardType = $values['card-type'];
        $cardValue = $values['card-value'];
        $pointsRequired = $values['points-required'];
        $renderedFromValidation = true;
        $formPage = $form === 'add'
            ? __DIR__ . '/../card-add.php'
            : __DIR__ . '/../card-update.php';
        require $formPage;
        exit;
    }

    submitGiftCard($pdo, $form, $cardId, $values);

    if ($form === 'add') {
        header('Location: ../card-list.php');
        exit;
    }

    header('Location: ../card-update.php?card_id=' . $cardId . '&updated=1');
    exit;
}
