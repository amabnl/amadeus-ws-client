<?php

namespace Amadeus\Client\RequestOptions\Travel\ServiceList;

use Amadeus\Client\LoadParamsFromArray;

/**
 * OfferItem - request options
 *
 * OfferItem option used within Travel_ServiceList Request/CoreRequest/Offer.
 *
 * @package Amadeus\Client\RequestOptions\Travel\ServiceList
 */
class OfferItem extends LoadParamsFromArray
{
    /**
     * @var string
     */
    public $offerItemId;

    /**
     * @var string|null
     */
    public $ownerCode;

    /**
     * @var string|int|null
     */
    public $serviceId;

    /**
     * @var array|string[]|int[]|null
     */
    public $serviceIds;

    /**
     * @var array|Service[]|null
     */
    public $services;
}
