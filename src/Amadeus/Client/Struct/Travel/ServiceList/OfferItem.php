<?php

namespace Amadeus\Client\Struct\Travel\ServiceList;

/**
 * OfferItem
 *
 * @package Amadeus\Client\Struct\Travel\ServiceList
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class OfferItem
{
    /**
     * @var string
     */
    public $OfferItemID;

    /**
     * @var string|null
     */
    public $OwnerCode;

    /**
     * @var Service[]
     */
    public $Service = [];

    /**
     * @param string $offerItemId
     * @param string|null $ownerCode
     * @param Service|Service[]|null $service
     */
    public function __construct($offerItemId, $ownerCode = null, $service = null)
    {
        $this->OfferItemID = $offerItemId;
        if ($ownerCode !== null) {
            $this->OwnerCode = $ownerCode;
        }
        if ($service !== null) {
            $this->Service = is_array($service) ? $service : [$service];
        }
    }
}
