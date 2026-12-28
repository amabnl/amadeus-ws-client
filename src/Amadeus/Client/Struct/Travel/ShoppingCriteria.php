<?php

namespace Amadeus\Client\Struct\Travel;

use Amadeus\Client\RequestOptions\Travel as TravelRequest;
use Amadeus\Client\Struct\Travel\ShoppingCriteria\ExistingOrderCriteria;
use Amadeus\Client\Struct\Travel\ShoppingCriteria\FarePreferences;
use Amadeus\Client\Struct\Travel\ShoppingCriteria\MarginCriteria;
use Amadeus\Client\Struct\Travel\ShoppingCriteria\PaymentCardCriteria;

/**
 * ShoppingCriteria message structure
 *
 * @package Amadeus\Client\Struct\Travel
 */
class ShoppingCriteria
{
    /**
     * @var MarginCriteria|null
     */
    public $MarginCriteria;

    /**
     * @var ExistingOrderCriteria|null
     */
    public $ExistingOrderCriteria;

    /**
     * @var FarePreferences|null
     */
    public $FarePreferences;

    /**
     * @var PaymentCardCriteria|null
     */
    public $PaymentCardCriteria;

    public function __construct(TravelRequest\ShoppingCriteria $options)
    {
        if ($options->marginCriteria !== null) {
            $this->MarginCriteria = new MarginCriteria(
                $options->marginCriteria->csxId,
                $options->marginCriteria->modelId,
            );
        }

        if ($options->existingOrderCriteria !== null) {
            $this->ExistingOrderCriteria = new ExistingOrderCriteria(
                $options->existingOrderCriteria->paxRefId,
                $options->existingOrderCriteria->orderId,
            );
        }

        if ($options->farePreferences !== null) {
            $this->FarePreferences = new FarePreferences(
                $options->farePreferences->preferencesContext,
            );
        }

        if ($options->paymentCardCriteria !== null) {
            $this->PaymentCardCriteria = new PaymentCardCriteria(
                $options->paymentCardCriteria->cardTypeCode,
                $options->paymentCardCriteria->issuerIdentificationNumber,
            );
        }
    }
}
