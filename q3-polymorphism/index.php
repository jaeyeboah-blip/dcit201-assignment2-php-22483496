<?php
declare(strict_types=1);

// Name: Jochobel Amma Essi Yeboah
// Student ID: 22483496
// Question 3: Polymorphism

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    private string $lastFourDigits;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber);

        if ($digits === null || strlen($digits) < 4) {
            throw new InvalidArgumentException("Invalid card number.");
        }

        $this->lastFourDigits = substr($digits, -4);
    }

    public function getName(): string
    {
        return "Card ending in " . $this->lastFourDigits;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException("Bank name cannot be empty.");
        }
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount < 0) {
        throw new InvalidArgumentException("Amount cannot be negative.");
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return $method->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

// TESTING

echo "QUESTION 3: POLYMORPHISM\n";
echo "========================\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal Fees Collected: GHS " .
    number_format($totalFees, 2) . "\n";

echo "\nINVALID MOBILE MONEY TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, 200.00);
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: "
        . $e->getMessage() . "\n";
}