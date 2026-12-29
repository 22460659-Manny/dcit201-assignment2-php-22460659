declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

echo "===== ONLINE CHECKOUT SYSTEM =====\n\n";

$amount = 200.00;

// Create one of each payment method
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.00;

// Process all payments using the same checkout function
echo "===== PAYMENT DETAILS =====\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "--------------------------\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\n===== TOTAL PAYMENT FEES =====\n";

echo "Total fees: GHS "
    . number_format($totalFees, 2) . "\n\n";

// Test invalid mobile money number
echo "===== INVALID PHONE NUMBER TEST =====\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: "
        . $e->getMessage() . "\n";
}

echo "\n===== END OF TESTING =====\n";
