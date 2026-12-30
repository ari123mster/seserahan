<?php

namespace App\Enums;

/** The drawn mark of a category. The values are stored in categories.icon, so renaming one orphans existing rows. */
enum CategoryIcon: string
{
    case Kotak = 'kotak';
    case Sajadah = 'sajadah';
    case Botol = 'botol';
    case Losion = 'losion';
    case Serum = 'serum';
    case Lipstik = 'lipstik';
    case Baju = 'baju';
    case Gantungan = 'gantungan';
    case Perhiasan = 'perhiasan';
    case Sepatu = 'sepatu';
    case Tas = 'tas';
    case Parfum = 'parfum';
    case Jam = 'jam';
    case Cincin = 'cincin';
    case Uang = 'uang';
    case Buku = 'buku';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
