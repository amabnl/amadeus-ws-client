<?php

namespace Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * ExistingOrderCriteria
 *
 * @package Amadeus\Client\Struct\Travel\ShoppingCriteria
 */
class ExistingOrderCriteria
{
    /**
     * @var string|string[]
     */
    public $PaxRefID;

    /**
     * @var Order
     */
    public $Order;

    /**
     * @param string|string[] $paxRefId
     * @param string $orderId
     */
    public function __construct($paxRefId, $orderId)
    {
        $this->PaxRefID = $paxRefId;
        $this->Order = new Order($orderId);
    }
}
