<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

/**
 * PaymentInfo
 *
 * @package Amadeus\Client\Struct\Travel\OrderPay
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class PaymentInfo
{
    /**
     * @var Amount
     */
    public $Amount;

    /**
     * @var string
     */
    public $TypeCode;

    /**
     * @var PayerContactInfo|null
     */
    public $PayerContactInfo;

    /**
     * @var SecurePaymentVersion2|null
     */
    public $SecurePaymentVersion2;

    /**
     * @var PaymentMethod
     */
    public $PaymentMethod;

    /**
     * @param Amount $amount
     * @param string $typeCode
     * @param PaymentMethod $paymentMethod
     * @param PayerContactInfo|null $payerContactInfo
     * @param SecurePaymentVersion2|null $securePayment
     */
    public function __construct($amount, $typeCode, PaymentMethod $paymentMethod, $payerContactInfo = null, $securePayment = null)
    {
        $this->Amount = $amount;
        $this->TypeCode = $typeCode;
        $this->PayerContactInfo = $payerContactInfo;
        $this->SecurePaymentVersion2 = $securePayment;
        $this->PaymentMethod = $paymentMethod;
    }
}
