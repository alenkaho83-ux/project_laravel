<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class CurrencyRates
{
    public static function getRates()
    {


        $url = config('currency_rates.api_url');

        $client = new Client();

        $response = $client->request('GET', $url);

        if ($response->getStatusCode() !== 200) {
            throw new Exception('There is a problem with currency rate service');
        }


        $rates = json_decode($response->getBody()->getContents(), true);


        foreach ($rates as $rate) {
            $rates2[$rate['ccy']] = $rate['sale'];
        }


        foreach (CurrencyConversion::getCurrencies() as $currency) {

            if (!$currency->isMain()) {
                if (!isset($rates2[$currency->code])) {
                    throw new Exception('There is a problem with currency ' . $currency->code);
                } else {
                    $currency->update(['rate' => $rates2[$currency->code]]);

                    $currency->touch();
                }
            }
        }
    }
}
