<?php

use App\Models\Currency;
use Illuminate\Support\Str;

if (!function_exists('formatPrice')) {
    function formatPrice($amount, $currency = null): string
    {
        if (!$currency) {
            $currency = Currency::where('is_base', true)->first();
        }
        $symbol = $currency ? $currency->symbol : '$';
        $decimalPlaces = $currency ? $currency->decimal_places : 2;
        $decimalSep = $currency ? $currency->decimal_separator : '.';
        $thousandSep = $currency ? $currency->thousand_separator : ',';
        return $symbol . number_format($amount, $decimalPlaces, $decimalSep, $thousandSep);
    }
}

if (!function_exists('generateSlug')) {
    function generateSlug($string): string
    {
        return Str::slug($string);
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'd M Y'): string
    {
        if (!$date) return '';
        if (is_string($date)) $date = \Carbon\Carbon::parse($date);
        return $date->format($format);
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date, $format = 'M d, Y h:i A'): string
    {
        if (!$date) return '';
        if (is_string($date)) $date = \Carbon\Carbon::parse($date);
        return $date->format($format);
    }
}

if (!function_exists('userTimezone')) {
    function userTimezone($date, $format = 'M d, Y h:i A', $timezone = null): string
    {
        if (!$date) return '';
        if (is_string($date)) $date = \Carbon\Carbon::parse($date);
        $tz = $timezone ?: config('marketplace.timezone', 'UTC');
        return $date->timezone($tz)->format($format);
    }
}

if (!function_exists('formatDateDiff')) {
    function formatDateDiff($date): string
    {
        if (!$date) return '';
        if (is_string($date)) $date = \Carbon\Carbon::parse($date);
        return $date->diffForHumans();
    }
}

if (!function_exists('truncateText')) {
    function truncateText($text, $length = 100): string
    {
        if (strlen($text) <= $length) return $text;
        return substr($text, 0, $length) . '...';
    }
}

if (!function_exists('getInitials')) {
    function getInitials($name): string
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return substr($initials, 0, 2);
    }
}

if (!function_exists('maskEmail')) {
    function maskEmail($email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $len = strlen($name);
        $masked = substr($name, 0, 2) . str_repeat('*', $len - 2);
        return $masked . '@' . $parts[1];
    }
}

if (!function_exists('maskPhone')) {
    function maskPhone($phone): string
    {
        $len = strlen($phone);
        if ($len <= 4) return $phone;
        return str_repeat('*', $len - 4) . substr($phone, -4);
    }
}

if (!function_exists('randomColor')) {
    function randomColor(): string
    {
        return '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('getFileSize')) {
    function getFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

if (!function_exists('sanitizeHtml')) {
    function sanitizeHtml($html): string
    {
        return strip_tags($html, '<p><br><b><strong><i><em><u><ol><ul><li><a><img><table><tr><td><th><h1><h2><h3><h4><h5><h6><blockquote><pre><code><span><div>');
    }
}

if (!function_exists('generateOrderNumber')) {
    function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(Str::random(8)) . '-' . time();
    }
}

if (!function_exists('generateSKU')) {
    function generateSKU($product, $variant = null): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $product->name), 0, 3));
        $suffix = $variant ? '-' . strtoupper(Str::random(4)) : '';
        return $prefix . '-' . $product->id . $suffix;
    }
}

if (!function_exists('imageUrl')) {
    function imageUrl($path, $type = 'product'): string
    {
        if ($path) {
            if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                return asset($path);
            }
            return asset('storage/' . $path);
        }
        $placeholders = [
            'product' => 'https://placehold.co/400x400/e2e8f0/64748b?text=Product',
            'category' => 'https://placehold.co/400x400/e2e8f0/64748b?text=Category',
            'brand' => 'https://placehold.co/200x100/e2e8f0/64748b?text=Brand',
            'blog' => 'https://placehold.co/800x400/e2e8f0/64748b?text=Blog',
            'banner' => 'https://placehold.co/1200x400/e2e8f0/64748b?text=Banner',
            'vendor' => 'https://placehold.co/200x200/e2e8f0/64748b?text=Store',
            'avatar' => 'https://placehold.co/100x100/e2e8f0/64748b?text=User',
            'review' => 'https://placehold.co/60x60/e2e8f0/64748b?text=Review',
        ];
        return $placeholders[$type] ?? $placeholders['product'];
    }
}

if (!function_exists('currencySymbol')) {
    function currencySymbol($code): string
    {
        $symbols = [
            'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹',
            'JPY' => '¥', 'AUD' => 'A$', 'CAD' => 'C$', 'CHF' => 'Fr',
            'CNY' => '¥', 'SEK' => 'kr', 'NZD' => 'NZ$', 'MXN' => 'Mex$',
            'SGD' => 'S$', 'HKD' => 'HK$', 'KRW' => '₩', 'TRY' => '₺',
            'RUB' => '₽', 'ZAR' => 'R', 'BRL' => 'R$', 'TWD' => 'NT$',
        ];
        return $symbols[strtoupper($code)] ?? $code;
    }
}
