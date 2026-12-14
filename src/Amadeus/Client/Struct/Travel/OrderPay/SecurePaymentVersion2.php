<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

class SecurePaymentVersion2
{
    /** @var string */
    public $PaymentTrxChannelCode;

    public function __construct($channelCode)
    {
        $this->PaymentTrxChannelCode = $channelCode;
    }
}
