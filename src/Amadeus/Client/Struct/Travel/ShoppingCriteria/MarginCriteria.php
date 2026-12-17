<?php

namespace Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * MarginCriteria
 *
 * @package Amadeus\Client\Struct\Travel\ShoppingCriteria
 */
class MarginCriteria
{
    /**
     * @var string
     */
    public $CSXID;

    /**
     * @var string
     */
    public $ModelID;

    /**
     * @param string|null $csxId
     * @param string|null $modelId
     */
    public function __construct($csxId, $modelId)
    {
        $this->CSXID = $csxId;
        $this->ModelID = $modelId;
    }
}
