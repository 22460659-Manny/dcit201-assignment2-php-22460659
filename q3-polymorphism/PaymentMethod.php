declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
