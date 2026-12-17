<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

/**
 * FarePreferences - request options
 *
 * The PreferencesContext attribute can be used to require Upsell offers
 * (value "Upsell").
 *
 * @package Amadeus\Client\RequestOptions\Travel
 */
class FarePreferences extends LoadParamsFromArray
{
    /**
     * Preference level context. Use "Upsell" to request Upsell offers.
     *
     * @var string|null
     */
    public $preferencesContext;
}
