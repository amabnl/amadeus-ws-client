<?php

namespace Amadeus\Client\Struct\Travel\OfferPrice;

use Amadeus\Client\RequestOptions\Travel as TravelRequest;
use Amadeus\Client\Struct\Travel\AbstractOfferRequest;
use Amadeus\Client\Struct\Travel\PricedOffer;
use Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * Request
 *
 * @package Amadeus\Client\Struct\Travel\OfferPrice
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class Request extends AbstractOfferRequest
{
    /**
     * @var PricedOffer
     */
    public $PricedOffer;

    /**
     * @var ShoppingCriteria|null
     */
    public $ShoppingCriteria;

    /**
     * @param TravelRequest\DataList[] $requestDataLists
     * @param TravelRequest\PricedOffer $requestPricedOffer
     * @param TravelRequest\ShoppingCriteria|null $requestShoppingCriteria
     */
    public function __construct(
        array $requestDataLists,
        TravelRequest\PricedOffer $requestPricedOffer,
        ?TravelRequest\ShoppingCriteria $requestShoppingCriteria = null,
    ) {
        $this->loadDataLists($requestDataLists);
        $this->PricedOffer = $this->makePricedOffer($requestPricedOffer);

        if ($requestShoppingCriteria !== null) {
            $this->ShoppingCriteria = new ShoppingCriteria($requestShoppingCriteria);
        }
    }

    /**
     * @param TravelRequest\SelectedOffer $selectedOffer
     * @return SelectedOffer
     */
    protected function makeSelectedOffer(TravelRequest\SelectedOffer $selectedOffer)
    {
        return new SelectedOffer(
            $selectedOffer->ownerCode,
            $selectedOffer->shoppingResponseRefID,
            array_map(static function (TravelRequest\SelectedOfferItem $selectedOfferItem) {
                $result = new SelectedOfferItem(
                    $selectedOfferItem->offerItemRefId,
                    $selectedOfferItem->paxRefId
                );

                if ($selectedAlaCarteOfferItem = $selectedOfferItem->selectedAlaCarteOfferItem) {
                    $result->setSelectedAlaCarteOfferItem(
                        new SelectedAlaCarteOfferItem($selectedAlaCarteOfferItem->quantity)
                    );
                }

                if ($selectedSeat = $selectedOfferItem->selectedSeat) {
                    $result->setSelectedSeat(new SelectedSeat($selectedSeat->rowNumber, $selectedSeat->column));
                }

                return $result;
            }, $selectedOffer->selectedOfferItems),
            $selectedOffer->offerRefID
        );
    }
}
