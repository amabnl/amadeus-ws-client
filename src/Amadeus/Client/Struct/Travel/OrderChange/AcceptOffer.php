<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

/**
 * AcceptOffer
 *
 * @package Amadeus\Client\Struct\Travel\OrderRetrieve
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class AcceptOffer
{
    /**
     * @var SelectedOffer[]
     */
    public $SelectedOffer;

    /**
     * @param SelectedOffer|SelectedOffer[] $selectedOffer
     */
    public function __construct($selectedOffer)
    {
        $this->SelectedOffer = is_array($selectedOffer) ? array_values($selectedOffer) : [$selectedOffer];
    }
}
