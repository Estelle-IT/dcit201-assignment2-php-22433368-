<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
// q3

$paymentMethods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($paymentMethods as $method) {
    echo checkout($method, 200.00) . "\n";
    $totalFees += $method->getFee(200.00);
}
echo 'Total of all fees: GHS ' . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money number rejected: ' . $error->getMessage() . "\n";
}