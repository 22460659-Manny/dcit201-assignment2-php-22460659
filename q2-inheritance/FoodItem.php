declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 2: Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $today);

        if ($date === false || $date->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException(
                "Today's date must be in Y-m-d format."
            );
        }

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}
