<?php

namespace Amadeus\Client\RequestOptions;

/**
 * Travel_OrderPay Request Options
 *
 * @package Amadeus\Client\RequestOptions
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class TravelOrderPayOptions extends AbstractTravelOptions
{
    const PAYMENT_TYPE_CASH = 'CA';
    const PAYMENT_TYPE_CREDIT_CARD = 'CC';

    /**
     * @var string
     */
    public $orderId;

    /**
     * @var string
     */
    public $ownerCode;

    /**
     * @var float
     */
    public $amount;

    /**
     * @var string
     */
    public $currencyCode;

    /**
     * @var string self::PAYMENT_TYPE_*
     */
    public $type;

    /** @var string|null Credit card vendor code (e.g. VI, CA, AX) */
    public $cardVendorCode;

    /** @var string|null Credit card number */
    public $cardNumber;

    /** @var string|null Card security code (CVV) */
    public $seriesCode;

    /** @var string|null Cardholder name */
    public $cardHolderName;

    /** @var string|null Card expiration date (MMYY) */
    public $expirationDate;

    /** @var string|null Payment transaction channel code (e.g. MO) */
    public $paymentTrxChannelCode;

    /** @var string|null Payer first name */
    public $payerFirstName;

    /** @var string|null Payer last name */
    public $payerLastName;

    /** @var string|null Payer email */
    public $payerEmail;

    /** @var array|null Cardholder address */
    public $cardHolderAddress;
}
