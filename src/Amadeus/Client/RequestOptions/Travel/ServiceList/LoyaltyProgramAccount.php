<?php

namespace Amadeus\Client\RequestOptions\Travel\ServiceList;

use Amadeus\Client\LoadParamsFromArray;

/**
 * LoyaltyProgramAccount - request options
 *
 * A rewards program account (LoyaltyProgramAccountType) used within
 * Travel_ServiceList Request/Paxs/Pax/LoyaltyProgramAccount. All fields are
 * optional and emitted only when supplied.
 *
 * @package Amadeus\Client\RequestOptions\Travel\ServiceList
 */
class LoyaltyProgramAccount extends LoadParamsFromArray
{
    /**
     * Loyalty Program Name. Example: Miles and More.
     *
     * @var string|null
     */
    public $programName;

    /**
     * Loyalty Program ID. Example: MAM.
     *
     * @var string|null
     */
    public $programCode;

    /**
     * Loyalty Program account number.
     *
     * @var string|null
     */
    public $accountNumber;

    /**
     * Loyalty Program information URL.
     *
     * @var string|null
     */
    public $url;

    /**
     * Loyalty Program sign-in ID (or username).
     *
     * @var string|null
     */
    public $signInId;

    /**
     * Loyalty Program tier code.
     *
     * @var string|null
     */
    public $tierCode;

    /**
     * Loyalty Program tier name.
     *
     * @var string|null
     */
    public $tierName;

    /**
     * Loyalty Program account priority within the tier (e.g. Platinum).
     *
     * @var string|null
     */
    public $tierPriorityText;

    /**
     * Name of the organization providing the Loyalty Program. Example: 6X.
     *
     * @var string|null
     */
    public $providerName;
}
