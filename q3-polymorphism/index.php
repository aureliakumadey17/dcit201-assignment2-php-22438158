<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 3: Polymorphism

require_once 'Payment.php';

$payments =[
    new MobileMoney(Network::MTN, "0244567765"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];


foreach ($payments as $method) {
    echo checkout($method, 200.00);
    echo "\n";
}

$totalFees = 0;

foreach ($payments as $method) {
    $totalFees += $method->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

echo "\nINVALID MOBILE MONEY NUMBER REJECTION TEST\n";
try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}