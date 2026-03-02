<?php

if (!function_exists('ordinal_suffix')) {
    function ordinal_suffix($number)
    {
        if ($number % 100 >= 11 && $number % 100 <= 13) {
            return $number . 'th';
        }
        switch ($number % 10) {
            case 1:
                return $number . 'st';
            case 2:
                return $number . 'nd';
            case 3:
                return $number . 'rd';
            default:
                return $number . 'th';
        }
    }
}

if (!function_exists('formatBanglaDate')) {
    function formatBanglaDate($dateString)
    {
        $date = \Carbon\Carbon::parse($dateString);

        $englishMonths = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];

        $banglaMonths = [
            'জানুয়ারী',
            'ফেব্রুয়ারী',
            'মার্চ',
            'এপ্রিল',
            'মে',
            'জুন',
            'জুলাই',
            'আগস্ট',
            'সেপ্টেম্বর',
            'অক্টোবর',
            'নভেম্বর',
            'ডিসেম্বর'
        ];

        $formattedDate = $date->format('d F, Y');

        $banglaFormattedDate = str_replace($englishMonths, $banglaMonths, $formattedDate);

        $banglaFormattedDate = str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'],
            $banglaFormattedDate
        );

        return $banglaFormattedDate;
    }
}

if (!function_exists('convertToBanglaNumber')) {
    function convertToBanglaNumber($number)
    {
        $eng_numbers = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '0'];
        $bangla_numbers = ['১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯', '০'];
        return str_replace($eng_numbers, $bangla_numbers, $number);
    }
}
