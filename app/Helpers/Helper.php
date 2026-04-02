<?php

namespace App\Helpers;

class Helper
{
    public static function numberToWords($num)
    {
        $num = (int) $num;
        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen',
        ];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        if ($num < 20) {
            return $ones[$num];
        }
        if ($num < 100) {
            return $tens[floor($num / 10)].($num % 10 ? ' '.$ones[$num % 10] : '');
        }
        if ($num < 1000) {
            return $ones[floor($num / 100)].' Hundred'.($num % 100 ? ' '.self::numberToWords($num % 100) : '');
        }
        if ($num < 100000) {
            return self::numberToWords(floor($num / 1000)).' Thousand'.($num % 1000 ? ' '.self::numberToWords($num % 1000) : '');
        }
        if ($num < 10000000) {
            return self::numberToWords(floor($num / 100000)).' Lakh'.($num % 100000 ? ' '.self::numberToWords($num % 100000) : '');
        }

        return self::numberToWords(floor($num / 10000000)).' Crore'.($num % 10000000 ? ' '.self::numberToWords($num % 10000000) : '');
    }
}
