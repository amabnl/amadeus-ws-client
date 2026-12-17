<?php

namespace Amadeus\Client\Struct\Travel;

/**
 * PricedOffer
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class PricedOffer
{
    /**
     * SelectedOffer is maxOccurs="unbounded" in the schema: an array is
     * serialized by SoapClient as repeated <SelectedOffer> elements.
     *
     * @var AbstractSelectedOffer|AbstractSelectedOffer[]
     */
    public $SelectedOffer;

    /**
     * @param AbstractSelectedOffer|AbstractSelectedOffer[] $selectedOffer
     */
    public function __construct($selectedOffer)
    {
        $offers = is_array($selectedOffer) ? $selectedOffer : [$selectedOffer];

        if (empty($offers)) {
            throw new \InvalidArgumentException('PricedOffer requires at least one SelectedOffer');
        }

        foreach ($offers as $offer) {
            if (!$offer instanceof AbstractSelectedOffer) {
                throw new \InvalidArgumentException(
                    'PricedOffer expects AbstractSelectedOffer or an array of AbstractSelectedOffer'
                );
            }
        }

        $this->SelectedOffer = is_array($selectedOffer) ? array_values($selectedOffer) : $selectedOffer;
    }
}
