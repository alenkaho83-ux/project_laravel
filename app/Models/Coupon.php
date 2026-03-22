<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Services\CurrencyConversion;

class Coupon extends Model
{
    protected $fillable = ['code', 'currency_id', 'value', 'type',  'only_once', 'expired_at', 'description'];

    protected $dates = ['expired_at'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function isAbsolute()
    {
        return $this->type === 1;
    }
    public function isOnlyOnce()
    {
        return $this->only_once === 1;
    }

    public function availableForUse()
    {
        $this->refresh();
        if (!$this->isOnlyOnce() || $this->orders->count() === 0) {
            return is_null($this->expired_at) || $this->expired_at->gte(Carbon::now());
        }
        return false;
    }

    public function applyCost($price, Currency $currency)
    {
        if ($this->isAbsolute()) {

            return round($price - CurrencyConversion::convert($this->value, $this->currency->code, $currency->code), 2);
        } else {
            return round($price - ($price * $this->value / 100), 2);
        }
    }
}
