<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
