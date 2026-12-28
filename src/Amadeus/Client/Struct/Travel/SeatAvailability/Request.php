<?php

namespace Amadeus\Client\Struct\Travel\SeatAvailability;

use Amadeus\Client\Struct\Travel\ShoppingResponse;

/**
 * Request
 *
 * @package Amadeus\Client\Struct\Travel\SeatAvailability
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class Request
{
    /**
     * @var CoreRequest
     */
    public $CoreRequest;

    /**
     * @var ShoppingResponse
     */
    public $ShoppingResponse;

    /**
     * @var Paxs
     */
    public $Paxs;

    public function __construct(CoreRequest $coreRequest)
    {
        $this->CoreRequest = $coreRequest;
    }

    public function setShoppingResponse(ShoppingResponse $ShoppingResponse)
    {
        $this->ShoppingResponse = $ShoppingResponse;
    }

    public function setPaxs(Paxs $Paxs)
    {
        $this->Paxs = $Paxs;
    }
}
