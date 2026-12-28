<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
// q3

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value}) - {$this->phone}";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
