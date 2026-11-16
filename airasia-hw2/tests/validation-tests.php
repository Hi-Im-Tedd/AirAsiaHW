<?php
require_once __DIR__ . '/../includes/validation.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

$validGiftCard = [
    'card-name' => 'Test Gift Card',
    'card-type' => 'E-Gift Card',
    'card-value' => '25.00',
    'points-required' => '100',
];

$tests = [
    'Valid Gift Card data' => [$validGiftCard],
    'Blank Card Name' => [
        array_replace($validGiftCard, ['card-name' => '   ']),
    ],
    'Altered or invalid Card Type' => [
        array_replace($validGiftCard, ['card-type' => 'Altered Card Type']),
    ],
    'Zero or negative Card Value' => [
        array_replace($validGiftCard, ['card-value' => '0']),
        array_replace($validGiftCard, ['card-value' => '-1']),
    ],
    'Invalid Points Required' => [
        array_replace($validGiftCard, ['points-required' => '-1']),
        array_replace($validGiftCard, ['points-required' => '1.5']),
    ],
];

$failedInputs = 0;
foreach ($tests as $name => $inputs) {
    $passedValidation = true;
    foreach ($inputs as $input) {
        $result = validateGiftCardSubmission($input);
        if ($result['errors'] !== []) {
            $passedValidation = false;
        }
    }

    if ($passedValidation) {
        echo "PASS: {$name}\n";
    } else {
        ++$failedInputs;
        echo "FAIL: {$name}\n";
    }
}

echo sprintf(
    "\n%d/%d inputs passed validation.\n",
    count($tests) - $failedInputs,
    count($tests)
);
exit($failedInputs === 0 ? 0 : 1);