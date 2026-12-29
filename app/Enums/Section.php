<?php

namespace App\Enums;

/** The two sheets of the source spreadsheet. */
enum Section: string
{
    case Seserahan = 'seserahan';
    case Mahar = 'mahar';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
