<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

/**
 * MarginCriteria - request options
 *
 * In order to compute margins, markup and service fees, ModelID and CSXID
 * should be passed under this node.
 *
 * @package Amadeus\Client\RequestOptions\Travel
 */
class MarginCriteria extends LoadParamsFromArray
{
    /**
     * CSX ID. Example: 0
     *
     * @var string|null
     */
    public $csxId;

    /**
     * Model ID. Example: 2QDCRM
     *
     * @var string|null
     */
    public $modelId;
}
