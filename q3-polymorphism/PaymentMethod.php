<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
