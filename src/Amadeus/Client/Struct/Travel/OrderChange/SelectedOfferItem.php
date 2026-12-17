<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

use Amadeus\Client\Struct\Travel\OfferPrice\SelectedAlaCarteOfferItem;

/**
 * SelectedOfferItem
 *
 * @package Amadeus\Client\Struct\Travel\OrderRetrieve
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class SelectedOfferItem
{
    /**
     * @var string
     */
    public $OfferItemRefID;

    /**
     * @var string[]
     */
    public $PaxRefID;

    /**
     * Property name must match the XSD element exactly (capital "L"):
     * SoapClient matches property names case-sensitively and silently
     * drops anything that does not match.
     *
     * @var SelectedAlaCarteOfferItem|null
     */
    public $SelectedALaCarteOfferItem;

    /**
     * @var SelectedSeat
     */
    public $SelectedSeat;

    /**
     * @param string $offerItemRefId
     * @param string|string[] $paxRefId
     */
    public function __construct($offerItemRefId, $paxRefId)
    {
        $this->OfferItemRefID = $offerItemRefId;
        $this->PaxRefID = $paxRefId;
    }

    public function setSelectedAlaCarteOfferItem(SelectedAlaCarteOfferItem $selectedAlaCarteOfferItem)
    {
        $this->SelectedALaCarteOfferItem = $selectedAlaCarteOfferItem;
    }

    public function setSelectedSeat(SelectedSeat $selectedSeat)
    {
        $this->SelectedSeat = $selectedSeat;
    }
}
