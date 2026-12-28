<?php

namespace App\Support;

use Carbon\CarbonInterface;

class FormatDate
{
    /** @var array<int, string> */
    private const SHORT_MONTHS = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    /** @var array<int, string> */
    private const LONG_MONTHS = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public static function short(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '-';
        }

        return $date->day.' '.self::SHORT_MONTHS[$date->month - 1].' '.$date->year;
    }

    public static function long(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '-';
        }

        return $date->day.' '.self::LONG_MONTHS[$date->month - 1].' '.$date->year;
    }

    public static function timeRange(?string $start, ?string $end): string
    {
        if (! is_string($start) || ! is_string($end) || strlen($start) < 5 || strlen($end) < 5) {
            return '-';
        }

        return str_replace(':', '.', substr($start, 0, 5)).' - '.str_replace(':', '.', substr($end, 0, 5)).' WIB';
    }
}
