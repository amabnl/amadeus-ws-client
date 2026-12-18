<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

/**
 * ShoppingCriteria - request options
 *
 * Allows to specify fare options such as requesting Upsell offers, margin
 * criteria, payment card criteria and references to already purchased orders.
 *
 * @package Amadeus\Client\RequestOptions\Travel
 */
class ShoppingCriteria extends LoadParamsFromArray
{
    /**
     * Fare preferences (e.g. to require Upsell offers).
     *
     * @var FarePreferences|null
     */
    public $farePreferences;

    /**
     * Information to compute margin, markup and service fees.
     *
     * @var MarginCriteria|null
     */
    public $marginCriteria;

    /**
     * Requested card issuer type and identification number to require OB fees.
     *
     * @var PaymentCardCriteria|null
     */
    public $paymentCardCriteria;

    /**
     * Reference to the order and passenger that have already been purchased.
     *
     * @var ExistingOrderCriteria|null
     */
    public $existingOrderCriteria;
}
