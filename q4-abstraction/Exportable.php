<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
//q4


interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}