<?php

if (!function_exists('hitung_biaya_admin')) {
    function hitung_biaya_admin($total)
    {
        return ($total <= 20000000)
            ? $total * 0.005
            : $total * 0.0075;
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    function hitung_diskon_kupon($total, $kupon)
    {
        $kupon = strtoupper(trim($kupon));

        switch ($kupon) {
            case 'HEMAT':
                return $total * 0.15;

            case 'SUPER':
                return $total * 0.20;

            default:
                return 0;
        }
    }
}

if (!function_exists('hitung_cashback')) {
    function hitung_cashback($total)
    {
        return ($total > 10000000)
            ? $total * 0.02
            : 0;
    }
}