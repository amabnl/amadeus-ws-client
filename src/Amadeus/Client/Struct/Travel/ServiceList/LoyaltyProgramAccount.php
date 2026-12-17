<?php

namespace Amadeus\Client\Struct\Travel\ServiceList;

use Amadeus\Client\RequestOptions\Travel\ServiceList\LoyaltyProgramAccount as RequestLoyaltyProgramAccount;

/**
 * LoyaltyProgramAccount
 *
 * A rewards program account (LoyaltyProgramAccountType). All nodes are
 * optional and emitted only when supplied, following the XSD element order.
 *
 * @package Amadeus\Client\Struct\Travel\ServiceList
 */
class LoyaltyProgramAccount
{
    /**
     * @var string|null
     */
    public $ProgramName;

    /**
     * @var string|null
     */
    public $ProgramCode;

    /**
     * @var string|null
     */
    public $AccountNumber;

    /**
     * @var string|null
     */
    public $URL;

    /**
     * @var string|null
     */
    public $SignInID;

    /**
     * @var string|null
     */
    public $TierCode;

    /**
     * @var string|null
     */
    public $TierName;

    /**
     * @var string|null
     */
    public $TierPriorityText;

    /**
     * @var string|null
     */
    public $ProviderName;

    /**
     * @param RequestLoyaltyProgramAccount $account
     */
    public function __construct(RequestLoyaltyProgramAccount $account)
    {
        if ($account->programName !== null) {
            $this->ProgramName = $account->programName;
        }

        if ($account->programCode !== null) {
            $this->ProgramCode = $account->programCode;
        }

        if ($account->accountNumber !== null) {
            $this->AccountNumber = $account->accountNumber;
        }

        if ($account->url !== null) {
            $this->URL = $account->url;
        }

        if ($account->signInId !== null) {
            $this->SignInID = $account->signInId;
        }

        if ($account->tierCode !== null) {
            $this->TierCode = $account->tierCode;
        }

        if ($account->tierName !== null) {
            $this->TierName = $account->tierName;
        }

        if ($account->tierPriorityText !== null) {
            $this->TierPriorityText = $account->tierPriorityText;
        }

        if ($account->providerName !== null) {
            $this->ProviderName = $account->providerName;
        }
    }
}
