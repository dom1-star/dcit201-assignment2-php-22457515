<?php

require_once "PaymentMethod.php";

echo "<h2>Campus Online Checkout</h2>";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567890123456"),

    new CashPayment(),

    new BankTransfer("GCB Bank")
];

$amount = 200.00;

$totalFees = 0.0;

echo "<h3>Payment Details</h3>";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "<br><br>";

    $totalFees += $payment->getFee($amount);
}

echo "<h3>Total Fees</h3>";

echo "GHS " . number_format($totalFees, 2);


echo "<h3>Testing Invalid Mobile Money Number</h3>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

} catch (InvalidArgumentException $e) {

    echo "Invalid number rejected: " . $e->getMessage();
}

?>
