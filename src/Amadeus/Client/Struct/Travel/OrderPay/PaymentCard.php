<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

class PaymentCard
{
    /** @var string */
    public $CreditCardVendorCode;

    /** @var string */
    public $CardNumber;

    /** @var string */
    public $SeriesCode;

    /** @var string */
    public $CardIssuerName;

    /** @var string */
    public $ExpirationDate;

    /** @var CardholderContactInfo|null */
    public $CardholderContactInfo;

    public function __construct($vendorCode, $cardNumber, $seriesCode, $cardHolderName, $expirationDate, $address = null)
    {
        $this->CreditCardVendorCode = $vendorCode;
        $this->CardNumber = $cardNumber;
        $this->CardIssuerName = $cardHolderName;
        $this->ExpirationDate = $expirationDate;

        if ($seriesCode) {
            $this->SeriesCode = $seriesCode;
        }

        if ($address) {
            $this->CardholderContactInfo = new CardholderContactInfo($address);
        }
    }
}
