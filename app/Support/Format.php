<?php

namespace App\Support;

class Format
{
    public static function rupiah(float|string|null $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }
}
