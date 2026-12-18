<?php

namespace Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * Order
 *
 * @package Amadeus\Client\Struct\Travel\ShoppingCriteria
 */
class Order
{
    /**
     * @var string
     */
    public $OrderID;

    /**
     * @param string $orderId
     */
    public function __construct($orderId)
    {
        $this->OrderID = $orderId;
    }
}
