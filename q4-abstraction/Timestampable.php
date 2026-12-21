<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
