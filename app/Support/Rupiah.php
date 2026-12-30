<?php

namespace App\Support;

final class Rupiah
{
    public static function format(int $amount): string
    {
        return number_format($amount, 0, ',', '.');
    }

    /**
     * Turns what people type ("1250000", "1.250.000", "Rp 1.250.000,00") into plain digits.
     * Anything else, an array sent by a hand-made request included, is returned untouched
     * so the integer rule rejects it with a message.
     */
    public static function parse(mixed $input): mixed
    {
        if (! is_string($input)) {
            return $input;
        }

        $amount = preg_replace('/^rp\.?|\s+|,\d{1,2}$/i', '', trim($input));

        if (preg_match('/^\d{1,3}([.,]\d{3})+$|^\d+$/', $amount)) {
            return str_replace(['.', ','], '', $amount);
        }

        return $input;
    }
}
