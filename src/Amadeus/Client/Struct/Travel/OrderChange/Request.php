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
     * @var PaymentInfo|null
     */
    public $PaymentInfo;

    /**
     * @param RequestOptions\Travel\OrderChange\AcceptChange|null $acceptChange
     * @param RequestOptions\Travel\OrderChange\UpdateOrderItem|null $updateOrderItem
     * @param RequestOptions\Travel\DataList[]|null $dataLists
     * @param Order $order
     * @param RequestOptions\Travel\OrderChange\PaymentInfo|null $paymentInfo
     */
    public function __construct(
        $acceptChange,
        $updateOrderItem,
        $dataLists,
        Order $order,
        $paymentInfo = null,
    ) {
        $this->ChangeOrder = new ChangeOrder();

        if ($acceptChange) {
            $this->ChangeOrder->setAcceptChange(new AcceptChange($acceptChange->orderItemRefIds));
        }

        if ($updateOrderItem) {
            $offers = is_array($updateOrderItem->offer) ? $updateOrderItem->offer : [$updateOrderItem->offer];

            $selectedOffers = array_map(
                static function (RequestOptions\Travel\SelectedOffer $offer) {
                    $selectedOfferItems = array_map(
                        static function (RequestOptions\Travel\SelectedOfferItem $item) {
                            $selectedOfferItem = new SelectedOfferItem(
                                $item->offerItemRefId,
                                is_array($item->paxRefId) ? array_values($item->paxRefId) : [$item->paxRefId],
                            );

                            $alaCarte = $item->selectedAlaCarteOfferItem;
                            if (is_array($alaCarte)) {
                                $alaCarte = reset($alaCarte) ?: null;
                            }
                            if ($alaCarte) {
                                $selectedOfferItem->setSelectedAlaCarteOfferItem(
                                    new SelectedAlaCarteOfferItem($alaCarte->quantity),
                                );
                            }

                            if ($selectedSeat = $item->selectedSeat) {
                                $selectedOfferItem->setSelectedSeat(
                                    new SelectedSeat($selectedSeat->rowNumber, $selectedSeat->column),
                                );
                            }

                            return $selectedOfferItem;
                        },
                        $offer->selectedOfferItems,
                    );

                    return new SelectedOffer(
                        $offer->offerRefID,
                        $offer->ownerCode,
                        $offer->shoppingResponseRefID,
                        $selectedOfferItems,
                    );
                },
                $offers,
            );

            $this->ChangeOrder->setUpdateOrderItem(
                new UpdateOrderItem(
                    new AcceptOffer($selectedOffers),
                ),
            );
        }

        $this->loadDataLists($dataLists ?? []);
        $this->Order = $order;

        if ($paymentInfo) {
            $this->PaymentInfo = PaymentInfo::fromOptions($paymentInfo);
        }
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
