<?php

namespace Amadeus\Client\Struct\Travel;

use Amadeus\Client\RequestOptions\Travel as TravelRequest;

/**
 * AbstractOfferRequest
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
abstract class AbstractOfferRequest
{
    /**
     * @var DataList
     */
    public $DataLists;

    /**
     * @param TravelRequest\DataList[] $requestDataLists
     * @return void
     */
    protected function loadDataLists(array $requestDataLists)
    {
        foreach ($requestDataLists as $requestDataList) {
            $this->DataLists = new DataList(new PaxList($requestDataList->paxList));
        }
    }

    /**
     * @param TravelRequest\PricedOffer $requestPricedOffer
     * @return PricedOffer
     */
    protected function makePricedOffer(TravelRequest\PricedOffer $requestPricedOffer)
    {
        $requestSelectedOffer = $requestPricedOffer->selectedOffer;

        // SelectedOffer is maxOccurs="unbounded": accept an array of offers
        // while keeping the single-offer shape for backwards compatibility.
        if (is_array($requestSelectedOffer)) {
            return new PricedOffer(
                array_map(function (TravelRequest\SelectedOffer $selectedOffer) {
                    return $this->makeSelectedOffer($selectedOffer);
                }, array_values($requestSelectedOffer))
            );
        }

        return new PricedOffer($this->makeSelectedOffer($requestSelectedOffer));
    }

    /**
     * @param TravelRequest\SelectedOffer $selectedOffer
     * @return AbstractSelectedOffer
     */
    abstract protected function makeSelectedOffer(TravelRequest\SelectedOffer $selectedOffer);
}
