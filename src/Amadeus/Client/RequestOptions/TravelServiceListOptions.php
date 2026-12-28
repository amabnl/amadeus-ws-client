<?php

namespace Amadeus\Client\RequestOptions;

use Amadeus\Client\RequestOptions\Travel\ServiceList\OfferItem;
use Amadeus\Client\RequestOptions\Travel\ServiceList\Pax;

/**
 * Travel_ServiceList Request Options
 *
 * @package Amadeus\Client\RequestOptions
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class TravelServiceListOptions extends AbstractTravelOptions
{
    /**
     * @var string
     */
    public $orderId;

    /**
     * @var string
     */
    public $ownerCode;

    /**
     * @var string
     */
    public $offerId;

    /**
     * @var string
     */
    public $offerItemId;

    /**
     * @var int|string
     */
    public $serviceId;

    /**
     * Repeatable offer items (Request/CoreRequest/Offer/OfferItem).
     *
     * @var OfferItem[]|array|null
     */
    public $offerItems;

    /**
     * Repeatable offer items (Request/CoreRequest/Offer/OfferItem).
     *
     * @var OfferItem[]|OfferItem|array|string|null
     */
    public $offerItem;

    public string $shoppingResponseId = '';

    /**
     * Passenger information (Request/Paxs/Pax) - optional.
     *
     * @var Pax[]|null
     */
    public $paxs;
}
