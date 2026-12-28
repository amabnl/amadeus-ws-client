<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

/**
 * ExistingOrderCriteria - request options
 *
 * References to Orders that were created from Offers that have already been
 * purchased, booked and/or are being held for a passenger.
 *
 * @package Amadeus\Client\RequestOptions\Travel
 */
class ExistingOrderCriteria extends LoadParamsFromArray
{
    /**
     * Reference(s) to a Passenger ID within this message.
     *
     * @var string|string[]
     */
    public $paxRefId;

    /**
     * Carrier assigned ID which uniquely identifies a specific Order.
     * Example: 1A_MNNWUT
     *
     * @var string
     */
    public $orderId;
}
