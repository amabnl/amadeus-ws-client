<?php

namespace Amadeus\Client\Struct\Travel\ServiceList;

use Amadeus\Client\RequestOptions\Travel\IdentityDoc as RequestIdentityDoc;
use Amadeus\Client\RequestOptions\Travel\ServiceList\LoyaltyProgramAccount as RequestLoyaltyProgramAccount;
use Amadeus\Client\RequestOptions\Travel\ServiceList\Pax as RequestPax;

/**
 * Pax
 *
 * Passenger details (PaxType). Only PaxID is mandatory; the remaining nodes
 * are only emitted when the corresponding option is provided. Node order
 * follows the AMA_TravelServiceListRQ PaxType sequence: PaxID, PTC,
 * ResidenceCountryCode, CitizenshipCountryCode, PaxRefID, ContactInfo,
 * IdentityDoc, Individual, LoyaltyProgramAccount.
 *
 * @package Amadeus\Client\Struct\Travel\ServiceList
 */
class Pax
{
    /**
     * @var string
     */
    public $PaxID;

    /**
     * @var string|null
     */
    public $PTC;

    /**
     * @var string|null
     */
    public $ResidenceCountryCode;

    /**
     * @var string|null
     */
    public $CitizenshipCountryCode;

    /**
     * @var string|null
     */
    public $PaxRefID;

    /**
     * @var ContactInfo|null
     */
    public $ContactInfo;

    /**
     * @var IdentityDoc[]|null
     */
    public $IdentityDoc;

    /**
     * @var Individual|null
     */
    public $Individual;

    /**
     * @var LoyaltyProgramAccount[]|null
     */
    public $LoyaltyProgramAccount;

    /**
     * @param RequestPax $pax
     */
    public function __construct(RequestPax $pax)
    {
        $this->PaxID = $pax->paxId;

        if ($pax->ptc !== null) {
            $this->PTC = $pax->ptc;
        }

        if ($pax->residenceCountryCode !== null) {
            $this->ResidenceCountryCode = $pax->residenceCountryCode;
        }

        if ($pax->citizenshipCountryCode !== null) {
            $this->CitizenshipCountryCode = $pax->citizenshipCountryCode;
        }

        if ($pax->paxRefId !== null) {
            $this->PaxRefID = $pax->paxRefId;
        }

        if ($pax->phoneNumber !== null || $pax->email !== null) {
            $this->ContactInfo = new ContactInfo(
                $pax->phoneNumber,
                $pax->phoneLabel,
                $pax->email,
                $pax->emailLabel,
            );
        }

        if (!empty($pax->identityDocs)) {
            $this->IdentityDoc = array_map(
                static function (RequestIdentityDoc $doc) {
                    return new IdentityDoc($doc);
                },
                $pax->identityDocs,
            );
        }

        if ($pax->genderCode !== null || $pax->titleName !== null || $pax->givenName !== null || $pax->surname !== null || $pax->birthdate !== null) {
            $this->Individual = new Individual(
                $pax->genderCode,
                $pax->titleName,
                $pax->givenName,
                $pax->surname,
                $pax->birthdate,
            );
        }

        if (!empty($pax->loyaltyProgramAccounts)) {
            $this->LoyaltyProgramAccount = array_map(
                static function (RequestLoyaltyProgramAccount $account) {
                    return new LoyaltyProgramAccount($account);
                },
                $pax->loyaltyProgramAccounts,
            );
        }
    }
}
