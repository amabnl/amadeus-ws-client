<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

/**
 * PaymentCardType of AMA_TravelOrderChangeRQ
 */
class PaymentCard
{
    public $CardNumber;

    public $SeriesCode;

    public $CardIssuerName;

    public $CreditCardVendorCode;

    public $ExpirationDate;

    /**
     * @var ContactInfo|null
     */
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

        if (!empty($address)) {
            $this->CardholderContactInfo = ContactInfo::withPostalAddress($address);
        }
    }
}
