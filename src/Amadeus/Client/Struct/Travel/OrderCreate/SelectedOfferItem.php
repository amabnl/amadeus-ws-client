<?php

namespace Amadeus\Client\Struct\Travel\OrderCreate;

use Amadeus\Client\Struct\Travel\OfferPrice\SelectedAlaCarteOfferItem;
use Amadeus\Client\Struct\Travel\OfferPrice\SelectedSeat;

/**
 * SelectedOfferItem
 *
 * @package Amadeus\Client\Struct\Travel\OrderCreate
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class SelectedOfferItem
{
    /**
     * @var string
     */
    public $OfferItemID;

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
    public $SelectedALaCarteOfferItem = null;

    /**
     * @var SelectedSeat|null
     */
    public $SelectedSeat = null;

    /**
     * @param string $offerItemID
     * @param string[] $paxRefID
     */
    public function __construct($offerItemID, array $paxRefID)
    {
        $this->OfferItemID = $offerItemID;
        $this->PaxRefID = $paxRefID;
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
