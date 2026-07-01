<?php

if (!function_exists('parseTanggal')) {
    function parseTanggal($value, string $format = 'd F Y', string $fallback = ''): string
    {
        if (!$value || in_array(trim((string) $value), ['-', ''], true)) {
            return $fallback;
        }
        try {
            return \Carbon\Carbon::parse($value)->locale('id')->translatedFormat($format);
        } catch (\Exception $e) {
            return $fallback;
        }
    }
}

if (!function_exists('hitungUmur')) {
    function hitungUmur($tglLahir, $createdAt, string $fallback = '-'): string
    {
        if (!$tglLahir || in_array(trim((string) $tglLahir), ['-', ''], true)) {
            return $fallback;
        }
        try {
            return \Carbon\Carbon::createFromDate($tglLahir)->diff($createdAt)->format('%y Tahun');
        } catch (\Exception $e) {
            return $fallback;
        }
    }
}
