<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// One checkout function handles every payment method.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "===== CAMPUS SHOP CHECKOUT =====\n\n";

// Create an array of payment methods.
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$amount = 200.00;
$totalFees = 0.0;

// Process each payment using the same checkout function.
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number.
echo "\nTesting invalid mobile money number:\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
