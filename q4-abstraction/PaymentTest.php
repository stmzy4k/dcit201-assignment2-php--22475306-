<?php

#Richmond Azuntaaba
##22475306
#Question 4

declare(strict_types=1);

require_once __DIR__ . '/Payable.php';
require_once __DIR__ . '/Auditable.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoneyPayment.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';

/** @var list<Payable> $payments */

$payments = [
    new MobileMoneyPayment('MOMO-223-01', '0200012345', 'MTN'),
    new CardPayment('CARD-223-02', '4821'),
    new CashPayment('CASH-223-03', 'Desk 2'),
];

$amount = 250.0;
echo "=== Settlement Receipts (GHS {$amount}) ===" . PHP_EOL;
foreach ($payments as $payment) {
    echo $payment->pay($amount) . PHP_EOL;
}

echo PHP_EOL . "=== Guardrail Checks ===" . PHP_EOL;
try {
    (new CardPayment('BAD-CARD', '12'))->pay(100.0);
    echo 'FAIL: expected InvalidArgumentException' . PHP_EOL;

} catch (InvalidArgumentException $e) {
    echo 'PASS: ' . $e->getMessage() . PHP_EOL;
}


