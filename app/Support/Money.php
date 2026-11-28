<?php

namespace App\Support;

class Money
{
    public static function cents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function total(string $price, int $quantity): string
    {
        $cents = self::cents($price) * $quantity;

        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }

    public static function format(int $cents): string
    {
        $negative = $cents < 0;
        $digits = ltrim((string) $cents, '-');
        $digits = str_pad($digits, 3, '0', STR_PAD_LEFT);
        $whole = substr($digits, 0, -2);
        $whole = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $whole);

        return 'Q'.($negative ? '-' : '').$whole.'.'.substr($digits, -2);
    }
}
