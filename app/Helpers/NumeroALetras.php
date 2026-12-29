<?php

namespace App\Helpers;

class NumeroALetras
{
    public static function convertir($numero): string
    {
        $n = (int) $numero;
        if ($n === 0) return 'cero';
        if ($n < 10) return self::unidades($n);
        if ($n < 20) return self::especiales($n);
        if ($n < 30) return self::veintis($n);
        if ($n < 100) {
            $d = intdiv($n, 10);
            $u = $n % 10;
            return $u === 0 ? self::decenas($d) : self::decenas($d) . ' y ' . self::unidades($u);
        }
        if ($n === 100) return 'cien';
        if ($n < 1000) {
            $c = intdiv($n, 100);
            $resto = $n % 100;
            return self::centenas($c) . ($resto > 0 ? ' ' . self::convertir($resto) : '');
        }
        return (string) $n;
    }

    private static function unidades($n): string
    {
        return ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'][$n];
    }

    private static function especiales($n): string
    {
        return ['diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve'][$n - 10];
    }

    private static function veintis($n): string
    {
        return ['veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'][$n - 20];
    }

    private static function decenas($n): string
    {
        return ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'][$n];
    }

    private static function centenas($n): string
    {
        return ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'][$n];
    }
}
