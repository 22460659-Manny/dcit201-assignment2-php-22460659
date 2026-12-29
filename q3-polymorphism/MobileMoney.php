declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain exactly 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
