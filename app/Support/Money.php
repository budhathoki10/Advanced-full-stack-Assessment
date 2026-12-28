<?php

namespace App\Support;

/** Formats stored decimal prices for display, in the currency set in config/tripdesk.php. */
final class Money
{
    public static function format(float|int|string|null $amount, bool $cents = false): string
    {
        $value = (float) ($amount ?? 0);
        $decimals = $cents || floor($value) != $value ? 2 : 0;

        return config('tripdesk.currency.symbol').number_format($value, $decimals);
    }
}
