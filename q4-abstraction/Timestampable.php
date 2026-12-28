<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
//q4


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}