<?php

namespace Amadeus\Client\RequestOptions\Travel\ServiceList;

use Amadeus\Client\LoadParamsFromArray;

/**
 * Service - request options
 *
 * Service option used within Travel_ServiceList Request/CoreRequest/Offer/OfferItem.
 *
 * @package Amadeus\Client\RequestOptions\Travel\ServiceList
 */
class Service extends LoadParamsFromArray
{
    /**
     * @var string|int
     */
    public $serviceId;
}
