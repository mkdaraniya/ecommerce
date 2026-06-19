<?php

namespace App\Services\Currency;

use App\Models\Currency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class CurrencyService
{
    protected ?Currency $baseCurrency = null;
    protected ?Currency $sessionCurrency = null;

    public function convert(float $amount, string $from, string $to, ?float $rate = null): float
    {
        if ($from === $to) {
            return round($amount, 2);
        }

        $fromCurrency = Currency::where('code', $from)->where('is_active', true)->first();
        $toCurrency = Currency::where('code', $to)->where('is_active', true)->first();

        if (!$fromCurrency || !$toCurrency) {
            return round($amount, 2);
        }

        if ($rate !== null) {
            return round($amount * $rate, 2);
        }

        $baseAmount = $amount / $fromCurrency->exchange_rate;
        return round($baseAmount * $toCurrency->exchange_rate, 2);
    }

    public function format(float $amount, ?string $currency = null): string
    {
        $currency = $currency ?? $this->getSessionCurrency();
        $currencyModel = Currency::where('code', $currency)->first();

        if (!$currencyModel) {
            return formatPrice($amount, $currency);
        }

        $converted = $this->convert($amount, $this->getBaseCurrency(), $currency);
        $symbol = $currencyModel->symbol;
        $decimalPlaces = $currencyModel->decimal_places ?? 2;
        $thousandsSep = $currencyModel->thousands_separator ?? ',';
        $decimalSep = $currencyModel->decimal_separator ?? '.';

        $formatted = number_format($converted, $decimalPlaces, $decimalSep, $thousandsSep);

        return $currencyModel->symbol_position === 'after'
            ? $formatted . $symbol
            : $symbol . $formatted;
    }

    public function getBaseCurrency(): string
    {
        if ($this->baseCurrency) {
            return $this->baseCurrency->code;
        }

        $currency = Cache::remember('base_currency', 3600, function () {
            return Currency::where('is_default', true)->where('is_active', true)->first();
        });

        $this->baseCurrency = $currency;

        return $currency ? $currency->code : config('app.currency', 'USD');
    }

    public function getAllCurrencies(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('active_currencies', 3600, function () {
            return Currency::where('is_active', true)->orderBy('name')->get();
        });
    }

    public function setSessionCurrency(string $code): void
    {
        $currency = Currency::where('code', $code)->where('is_active', true)->first();
        if ($currency) {
            Session::put('currency', $code);
            $this->sessionCurrency = $currency;
        }
    }

    public function getSessionCurrency(): ?string
    {
        if ($this->sessionCurrency) {
            return $this->sessionCurrency->code;
        }

        $code = Session::get('currency');

        if (!$code) {
            return $this->getBaseCurrency();
        }

        return $code;
    }

    public function getActiveCurrenciesForDropdown(): array
    {
        return $this->getAllCurrencies()->map(function ($currency) {
            return [
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
                'exchange_rate' => (float) $currency->exchange_rate,
            ];
        })->toArray();
    }

    public function clearCache(): void
    {
        Cache::forget('base_currency');
        Cache::forget('active_currencies');
    }
}
