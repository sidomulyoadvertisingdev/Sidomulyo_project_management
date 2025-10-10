<?php

if (!function_exists('safe_divide')) {
    /**
     * Membagi dua angka dengan aman tanpa error Division by zero.
     *
     * @param float|int $numerator
     * @param float|int $denominator
     * @param int $decimals
     * @param mixed $default
     * @return float|int
     */
    function safe_divide($numerator, $denominator, $decimals = 2, $default = 0)
    {
        if (empty($denominator) || $denominator == 0) {
            return $default;
        }

        return round($numerator / $denominator, $decimals);
    }
}
