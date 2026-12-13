<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

/**
 * PaymentMethod
 *
 * @package Amadeus\Client\Struct\Travel\OrderPay
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class PaymentMethod
{
    const TYPE_CASH = 'CA';

    /**
     * @var Cash|null
     */
    public $Cash;

    /**
     * @var PaymentCard|null
     */
    public $PaymentCard;

    /**
     * @param Cash|null $cash
     * @param PaymentCard|null $paymentCard
     */
    public function __construct($cash = null, $paymentCard = null)
    {
        $this->Cash = $cash;
        $this->PaymentCard = $paymentCard;
    }
}
