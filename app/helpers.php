<?php

if (! function_exists('versioned_asset')) {
    /**
     * asset() with a cache-busting query string based on the file's mtime,
     * so browsers fetch the new copy the moment a css/js file changes
     * instead of serving a stale cached one until a hard refresh.
     */
    function versioned_asset(string $path): string
    {
        $fullPath = public_path($path);
        $version = is_file($fullPath) ? filemtime($fullPath) : time();

        return asset($path).'?v='.$version;
    }
}

if (! function_exists('number_to_words_indian')) {
    /**
     * Spells out an integer using the Indian numbering system
     * (Crore/Lakh/Thousand/Hundred), e.g. 148255 -> "One Lakh Forty Eight Thousand Two Hundred Fifty Five".
     */
    function number_to_words_indian(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
            'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $twoDigits = function (int $n) use ($ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }

            return trim($tens[intdiv($n, 10)].' '.$ones[$n % 10]);
        };

        $crore = intdiv($number, 10000000);
        $number %= 10000000;
        $lakh = intdiv($number, 100000);
        $number %= 100000;
        $thousand = intdiv($number, 1000);
        $number %= 1000;
        $hundred = intdiv($number, 100);
        $rest = $number % 100;

        $words = '';
        if ($crore) {
            $words .= $twoDigits($crore).' Crore ';
        }
        if ($lakh) {
            $words .= $twoDigits($lakh).' Lakh ';
        }
        if ($thousand) {
            $words .= $twoDigits($thousand).' Thousand ';
        }
        if ($hundred) {
            $words .= $ones[$hundred].' Hundred ';
        }
        if ($rest) {
            $words .= $twoDigits($rest).' ';
        }

        return trim(preg_replace('/\s+/', ' ', $words));
    }
}

if (! function_exists('amount_in_words_inr')) {
    /**
     * e.g. 1482.55 -> "One Thousand Four Hundred Eighty Two Rupees and Fifty Five Paise Only".
     */
    function amount_in_words_inr(float $amount): string
    {
        $amount = round($amount, 2);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $result = number_to_words_indian($rupees).' Rupee'.($rupees === 1 ? '' : 's');

        if ($paise > 0) {
            $result .= ' and '.number_to_words_indian($paise).' Paise';
        }

        return $result.' Only';
    }
}
