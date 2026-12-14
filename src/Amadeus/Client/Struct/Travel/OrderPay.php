<?php

namespace Amadeus\Client\Struct\Travel;

use Amadeus\Client\RequestOptions\TravelOrderPayOptions;
use Amadeus\Client\Struct\BaseWsMessage;
use Amadeus\Client\Struct\Travel\OrderPay\Amount;
use Amadeus\Client\Struct\Travel\OrderPay\PayerContactInfo;
use Amadeus\Client\Struct\Travel\OrderPay\PaymentCard;
use Amadeus\Client\Struct\Travel\OrderPay\SecurePaymentVersion2;
use Amadeus\Client\Struct\Travel\OrderPay\Cash;
use Amadeus\Client\Struct\Travel\OrderPay\PaymentMethod;

/**
 * Travel_OrderPay message structure
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class OrderPay extends BaseWsMessage
{
    /**
     * @var Party
     */
    public $Party;

    /**
     * @var OrderPay\Request
     */
    public $Request;

    public function __construct(TravelOrderPayOptions $options)
    {
        $this->Party = new Party($options->party);
        $this->Request = new OrderPay\Request(
            new OrderPay\PaymentInfo(
                new Amount($options->amount, $options->currencyCode),
                $options->type,
                $this->getPaymentMethod($options),
                $this->getPayerContactInfo($options),
                $this->getSecurePayment($options)
            ),
            new Order(
                $options->orderId,
                $options->ownerCode
            )
        );
    }

    /**
     * @param TravelOrderPayOptions $options
     * @return PaymentMethod
     */
    private function getPaymentMethod($options)
    {
        $cash = null;
        $paymentCard = null;

        if ($options->type === PaymentMethod::TYPE_CASH) {
            $cash = new Cash(true);
        } elseif ($options->type === TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD) {
            $paymentCard = new PaymentCard(
                $options->cardVendorCode,
                $options->cardNumber,
                $options->seriesCode,
                $options->cardHolderName,
                $options->expirationDate,
                $options->cardHolderAddress
            );
        }

        return new PaymentMethod($cash, $paymentCard);
    }

    /**
     * @param TravelOrderPayOptions $options
     * @return PayerContactInfo|null
     */
    private function getPayerContactInfo($options)
    {
        if ($options->type !== TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD) {
            return null;
        }

        if (empty($options->payerFirstName) && empty($options->payerLastName)) {
            return null;
        }

        return new PayerContactInfo(
            $options->payerFirstName,
            $options->payerLastName,
            $options->payerEmail
        );
    }

    /**
     * @param TravelOrderPayOptions $options
     * @return SecurePaymentVersion2|null
     */
    private function getSecurePayment($options)
    {
        if ($options->type !== TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD) {
            return null;
        }

        if (empty($options->paymentTrxChannelCode)) {
            return null;
        }

        return new SecurePaymentVersion2($options->paymentTrxChannelCode);
    }
}
