<?php
if (!function_exists('hitungDiskon')) {
    function hitungDiskon($totalHarga) {
        $persen = 0;

        if ($totalHarga >= 50000000) {
            $persen = 15;
        } elseif ($totalHarga >= 30000000) {
            $persen = 10;
        } elseif ($totalHarga >= 10000000) {
            $persen = 5;
        }

        $nilaiDiskon = $totalHarga * ($persen / 100);

        return [
            'persen' => $persen,
            'diskon' => $nilaiDiskon
        ];
    }
}