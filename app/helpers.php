<?php

use Carbon\Carbon;

if (!function_exists('formatDateFromDatabase')) {
    /**
     * Format date from database to Indonesian readable format
     */
    function formatDateFromDatabase(?string $date, string $format = 'd F Y H:i'): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->translatedFormat($format);
    }
}

if (!function_exists('formatDateToDatabase')) {
    /**
     * Format date to database format (Y-m-d H:i:s)
     */
    function formatDateToDatabase(?string $date): ?string
    {
        if (!$date) {
            return null;
        }

        return Carbon::parse($date)->format('Y-m-d H:i:s');
    }
}

if (!function_exists('formatCurrency')) {
    /**
     * Format number to Indonesian currency
     */
    function formatCurrency(float|int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('formatNumber')) {
    /**
     * Format number with thousand separator
     */
    function formatNumber(float|int $number, int $decimals = 0): string
    {
        return number_format($number, $decimals, ',', '.');
    }
}
