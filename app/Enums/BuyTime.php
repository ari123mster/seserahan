<?php

namespace App\Enums;

/** The spreadsheet's "Keterangan" legend: red rows are bought soon, green rows later. */
enum BuyTime: string
{
    case Soon = 'dekat';
    case Later = 'lama';

    public function label(): string
    {
        return 'Dalam waktu '.$this->value;
    }

    public function short(): string
    {
        return ucfirst($this->value);
    }
}
