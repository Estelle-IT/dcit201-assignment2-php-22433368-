<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
// q3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
