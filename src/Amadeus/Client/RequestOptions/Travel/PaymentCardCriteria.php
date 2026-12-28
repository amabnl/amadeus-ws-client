<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

/**
 * PaymentCardCriteria - request options
 *
 * Requested card issuer type and identification number, used to require OB fees.
 *
 * @package Amadeus\Client\RequestOptions\Travel
 */
class PaymentCardCriteria extends LoadParamsFromArray
{
    /**
     * The two letter payment card type. Examples: VI, MC
     *
     * @var string
     */
    public $cardTypeCode;

    /**
     * Payment card IIN/BIN number. Example: 401123
     *
     * @var string|null
     */
    public $issuerIdentificationNumber;
}
