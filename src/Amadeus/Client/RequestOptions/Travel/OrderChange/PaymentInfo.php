<?php

namespace Amadeus\Client\RequestOptions\Travel\OrderChange;

use Amadeus\Client\LoadParamsFromArray;

/**
 * Travel_OrderChange PaymentInfo request options (cash or credit card).
 */
class PaymentInfo extends LoadParamsFromArray
{
    const TYPE_CASH = 'CA';
    const TYPE_CREDIT_CARD = 'CC';

    /**
     * self::TYPE_CASH | self::TYPE_CREDIT_CARD
     *
     * @var string
     */
    public $type;

    /**
     * Amount to pay for the added items, e.g. 60.00
     *
     * @var float|string
     */
    public $amount;

    /**
     * @var string
     */
    public $currencyCode;

    /**
     * Credit card vendor code, e.g. VI, CA, AX
     *
     * @var string|null
     */
    public $cardVendorCode;

    /**
     * @var string|null
     */
    public $cardNumber;

    /**
     * CVV / CVC
     *
     * @var string|null
     */
    public $seriesCode;

    /**
     * @var string|null
     */
    public $cardHolderName;

    /**
     * MMYY, e.g. 1225
     *
     * @var string|null
     */
    public $expirationDate;

    /**
     * SecurePaymentVersion2/PaymentTrxChannelCode, e.g. MO
     *
     * @var string|null
     */
    public $paymentTrxChannelCode;

    /**
     * @var string|null
     */
    public $payerFirstName;

    /**
     * @var string|null
     */
    public $payerLastName;

    /**
     * @var string|null
     */
    public $payerEmail;

    /**
     * Card holder billing address
     *
     * @var array{street?: string, building?: string, postalCode?: string, city?: string, state?: string, country?: string, countryCode?: string}|null
     */
    public $cardHolderAddress;
}
