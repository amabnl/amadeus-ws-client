<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

use Amadeus\Client\RequestOptions;
use Amadeus\Client\Struct\Travel\DataList;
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
     * Payment for the added items when the order is already paid / ticketed
     * ("Cross sell post issuance - instant payment").
     *
     * @var PaymentInfo|null
     */
    public $PaymentInfo;

    /**
     * @param RequestOptions\Travel\OrderChange\AcceptChange|null $acceptChange
     * @param RequestOptions\Travel\OrderChange\UpdateOrderItem|null $updateOrderItem
     * @param RequestOptions\Travel\DataList[] $dataLists
     * @param Order $order
     * @param RequestOptions\Travel\OrderChange\PaymentInfo|null $paymentInfo
     */
    public function __construct(
        $acceptChange,
        $updateOrderItem,
        array $dataLists,
        Order $order,
        $paymentInfo = null
    ) {
        $this->ChangeOrder = new ChangeOrder();

        if ($acceptChange) {
            $this->ChangeOrder->setAcceptChange(new AcceptChange($acceptChange->orderItemRefIds));
        }

        if ($updateOrderItem) {
            $selectedOfferItems = array_map(
                static function (RequestOptions\Travel\SelectedOfferItem $item) {
                    $selectedOfferItem = new SelectedOfferItem(
                        $item->offerItemRefId,
                        $item->paxRefId[0]
                    );

                    if ($selectedSeat = $item->selectedSeat) {
                        $selectedOfferItem->setSelectedSeat(
                            new SelectedSeat($selectedSeat->rowNumber, $selectedSeat->column)
                        );
                    }

                    return $selectedOfferItem;
                },
                $updateOrderItem->offer->selectedOfferItems
            );

            $this->ChangeOrder->setUpdateOrderItem(
                new UpdateOrderItem(
                    new AcceptOffer(
                        new SelectedOffer(
                            $updateOrderItem->offer->offerRefID,
                            $updateOrderItem->offer->ownerCode,
                            $updateOrderItem->offer->shoppingResponseRefID,
                            $selectedOfferItems
                        )
                    )
                )
            );
        }

        $this->loadDataLists($dataLists);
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
