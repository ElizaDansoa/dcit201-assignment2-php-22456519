<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 2: Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    protected int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        if ($storageGB <= 0) {
            throw new InvalidArgumentException(
                "Storage size must be greater than zero."
            );
        }

        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Storage: " . $this->storageGB . "GB";
    }
}
