<?php

namespace App\Services;

use App\Models\Currency;

class CurrencyService
{
    public function create(array $data): Currency
    {
        return Currency::create($data);
    }

    public function update(Currency $currency, array $data): Currency
    {
        $currency->update($data);
        return $currency;
    }
} 