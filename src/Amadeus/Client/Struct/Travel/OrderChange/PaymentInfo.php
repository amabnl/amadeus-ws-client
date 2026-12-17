<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

use Amadeus\Client\RequestOptions\Travel\OrderChange\PaymentInfo as PaymentInfoOptions;
use Amadeus\Client\Struct\Travel\OrderPay\Amount;
use Amadeus\Client\Struct\Travel\OrderPay\Cash;
use Amadeus\Client\Struct\Travel\OrderPay\PaymentMethod;
use Amadeus\Client\Struct\Travel\OrderPay\SecurePaymentVersion2;

/**
 * Travel_OrderChange Request/PaymentInfo (PaymentInfoType of AMA_TravelOrderChangeRQ).
 *
 * Unlike Travel_OrderPay, the payer goes into ContactInfo (there is no PayerContactInfo)
 * and the card holder address is a ContactInfoType (PostalAddress).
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
     * @var ContactInfo|null
     */
    public $ContactInfo;

    /**
     * @var PaymentMethod
     */
    public $PaymentMethod;

    /**
     * @var SecurePaymentVersion2|null
     */
    public $SecurePaymentVersion2;

    public static function fromOptions(PaymentInfoOptions $options)
    {
        $paymentInfo = new self();
        $paymentInfo->Amount = new Amount($options->amount, $options->currencyCode);
        $paymentInfo->TypeCode = $options->type;

        if ($options->type === PaymentInfoOptions::TYPE_CREDIT_CARD) {
            $paymentInfo->PaymentMethod = new PaymentMethod(
                null,
                new PaymentCard(
                    $options->cardVendorCode,
                    $options->cardNumber,
                    $options->seriesCode,
                    $options->cardHolderName,
                    $options->expirationDate,
                    $options->cardHolderAddress
                )
            );

            if (!empty($options->paymentTrxChannelCode)) {
                $paymentInfo->SecurePaymentVersion2 = new SecurePaymentVersion2($options->paymentTrxChannelCode);
            }

            if (!empty($options->payerLastName)) {
                $paymentInfo->ContactInfo = new ContactInfo(
                    $options->payerFirstName,
                    $options->payerLastName,
                    $options->payerEmail
                );
            }
        } else {
            $paymentInfo->PaymentMethod = new PaymentMethod(new Cash(true));
        }

        return $paymentInfo;
    }
}
