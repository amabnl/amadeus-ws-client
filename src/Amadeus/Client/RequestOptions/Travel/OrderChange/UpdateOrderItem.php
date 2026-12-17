<?php

namespace Amadeus\Client\RequestOptions\Travel\OrderChange;

use Amadeus\Client\LoadParamsFromArray;
use Amadeus\Client\RequestOptions\Travel\SelectedOffer;

class UpdateOrderItem extends LoadParamsFromArray
{
    /**
     * One offer, or several (SelectedOffer is maxOccurs=unbounded in the XSD).
     *
     * @var SelectedOffer|SelectedOffer[]
     */
    public $offer;
}
