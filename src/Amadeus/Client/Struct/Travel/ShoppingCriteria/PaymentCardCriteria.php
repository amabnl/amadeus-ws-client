<?php

namespace Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * PaymentCardCriteria
 *
 * @package Amadeus\Client\Struct\Travel\ShoppingCriteria
 */
class PaymentCardCriteria
{
    /**
     * @var string
     */
    public $CardTypeCode;

    /**
     * @var string
     */
    public $IssuerIdentificationNumber;

    /**
     * @param string $cardTypeCode
     * @param string|null $issuerIdentificationNumber
     */
    public function __construct($cardTypeCode, $issuerIdentificationNumber)
    {
        $this->CardTypeCode = $cardTypeCode;
        $this->IssuerIdentificationNumber = $issuerIdentificationNumber;
    }
}
