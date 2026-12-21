<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 3
declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
