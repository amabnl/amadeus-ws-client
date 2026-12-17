<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

use Amadeus\Client\RequestOptions;
use Amadeus\Client\Struct\Travel\DataList;
use Amadeus\Client\Struct\Travel\OfferPrice\SelectedAlaCarteOfferItem;
use Amadeus\Client\Struct\Travel\Order;
use Amadeus\Client\Struct\Travel\PaxList;

/**
 * Request
 *
 * @package Amadeus\Client\Struct\Travel\OrderRetrieve
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class Request
{
    /**
     * @var ChangeOrder
     */
    public $ChangeOrder;

    /**
     * @var DataList
     */
    public $DataLists;

    /**
     * @var Order
     */
    public $Order;

    /**
     * @param RequestOptions\Travel\OrderChange\AcceptChange|null $acceptChange
     * @param RequestOptions\Travel\OrderChange\UpdateOrderItem|null $updateOrderItem
     * @param RequestOptions\Travel\DataList[]|null $dataLists
     * @param Order $order
     */
    public function __construct(
        $acceptChange,
        $updateOrderItem,
        $dataLists,
        Order $order
    ) {
        $this->ChangeOrder = new ChangeOrder();

        if ($acceptChange) {
            $this->ChangeOrder->setAcceptChange(new AcceptChange($acceptChange->orderItemRefIds));
        }

        if ($updateOrderItem) {
            // SelectedOffer is maxOccurs=unbounded in the XSD: an order change may
            // add several A-La-Carte offers at once (e.g. a seat offer from
            // Travel_SeatAvailability and a service offer from Travel_ServiceList).
            $offers = is_array($updateOrderItem->offer) ? $updateOrderItem->offer : [$updateOrderItem->offer];

            $selectedOffers = array_map(
                static function (RequestOptions\Travel\SelectedOffer $offer) {
                    $selectedOfferItems = array_map(
                        static function (RequestOptions\Travel\SelectedOfferItem $item) {
                            // PaxRefID is maxOccurs=unbounded in the XSD
                            $selectedOfferItem = new SelectedOfferItem(
                                $item->offerItemRefId,
                                is_array($item->paxRefId) ? array_values($item->paxRefId) : [$item->paxRefId]
                            );

                            $alaCarte = $item->selectedAlaCarteOfferItem;
                            if (is_array($alaCarte)) {
                                $alaCarte = reset($alaCarte) ?: null;
                            }
                            if ($alaCarte) {
                                $selectedOfferItem->setSelectedAlaCarteOfferItem(
                                    new SelectedAlaCarteOfferItem($alaCarte->quantity)
                                );
                            }

                            if ($selectedSeat = $item->selectedSeat) {
                                $selectedOfferItem->setSelectedSeat(
                                    new SelectedSeat($selectedSeat->rowNumber, $selectedSeat->column)
                                );
                            }

                            return $selectedOfferItem;
                        },
                        $offer->selectedOfferItems
                    );

                    return new SelectedOffer(
                        $offer->offerRefID,
                        $offer->ownerCode,
                        $offer->shoppingResponseRefID,
                        $selectedOfferItems
                    );
                },
                $offers
            );

            $this->ChangeOrder->setUpdateOrderItem(
                new UpdateOrderItem(
                    new AcceptOffer($selectedOffers)
                )
            );
        }

        $this->loadDataLists($dataLists ?? []);
        $this->Order = $order;
    }

    /**
     * @param RequestOptions\Travel\DataList[] $requestDataLists
     * @return void
     */
    protected function loadDataLists(array $requestDataLists)
    {
        foreach ($requestDataLists as $requestDataList) {
            $this->DataLists = new DataList(new PaxList($requestDataList->paxList));
        }
    }
}
