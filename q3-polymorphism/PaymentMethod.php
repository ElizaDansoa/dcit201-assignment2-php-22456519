<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
