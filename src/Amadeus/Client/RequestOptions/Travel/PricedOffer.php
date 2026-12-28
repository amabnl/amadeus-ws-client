<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

class PricedOffer extends LoadParamsFromArray
{
    /**
     * @var SelectedOffer|SelectedOffer[]
     */
    public $selectedOffer;
}
