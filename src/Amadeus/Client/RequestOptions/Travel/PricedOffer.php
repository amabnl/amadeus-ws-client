<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

class PricedOffer extends LoadParamsFromArray
{
    /**
     * Offer(s) selected by the passenger.
     *
     * Per the NDC schema (CreateOrderType/SelectedOffer, maxOccurs="unbounded")
     * several offers can be priced / ordered in one request, each potentially
     * originating from a different shopping response.
     *
     * A single SelectedOffer is still accepted for backwards compatibility.
     *
     * @var SelectedOffer|SelectedOffer[]
     */
    public $selectedOffer;
}
