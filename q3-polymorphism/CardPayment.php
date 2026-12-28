<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        if (!preg_match('/^[0-9]+$/', $this->cardNumber) ||
            strlen($this->cardNumber) < 4) {
            throw new InvalidArgumentException(
                "Card number must contain at least 4 digits."
            );
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
