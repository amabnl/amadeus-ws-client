<?php

namespace Amadeus\Client\RequestOptions\Travel\ServiceList;

use Amadeus\Client\LoadParamsFromArray;
use Amadeus\Client\RequestOptions\Travel\IdentityDoc;

/**
 * Pax - request options
 *
 * Passenger details (PaxType) used within Travel_ServiceList Request/Paxs.
 * Only paxId is mandatory; the remaining fields are optional and emitted only
 * when supplied.
 *
 * @package Amadeus\Client\RequestOptions\Travel\ServiceList
 */
class Pax extends LoadParamsFromArray
{
    /**
     * Uniquely identifies the passenger within the message (PaxID).
     *
     * @var string
     */
    public $paxId;

    /**
     * Passenger type code driving pricing (PTC). Example: ADT, CHD.
     *
     * @var string|null
     */
    public $ptc;

    /**
     * ISO residence country code - optional.
     *
     * @var string|null
     */
    public $residenceCountryCode;

    /**
     * ISO citizenship country code - optional.
     *
     * @var string|null
     */
    public $citizenshipCountryCode;

    /**
     * Reference to another Passenger ID within this message, associating an
     * infant on lap to this adult Passenger (PaxRefID) - optional.
     *
     * @var string|null
     */
    public $paxRefId;

    /**
     * Contact phone label (ContactInfo/Phone/LabelText) - optional.
     *
     * @var string|null
     */
    public $phoneLabel;

    /**
     * Contact phone number (ContactInfo/Phone/PhoneNumberText) - optional.
     *
     * @var string|null
     */
    public $phoneNumber;

    /**
     * Contact email label (ContactInfo/EmailAddress/LabelText) - optional.
     *
     * @var string|null
     */
    public $emailLabel;

    /**
     * Contact email (ContactInfo/EmailAddress/EmailAddressText) - optional.
     *
     * @var string|null
     */
    public $email;

    /**
     * Identity document(s) - optional.
     *
     * @var IdentityDoc[]|null
     */
    public $identityDocs;

    /**
     * Gender code (Individual/GenderCode) - optional. Example: M, F.
     *
     * @var string|null
     */
    public $genderCode;

    /**
     * Title (Individual/TitleName) - optional. Example: MR.
     *
     * @var string|null
     */
    public $titleName;

    /**
     * Given name (Individual/GivenName) - optional.
     *
     * @var string|null
     */
    public $givenName;

    /**
     * Surname (Individual/Surname) - optional.
     *
     * @var string|null
     */
    public $surname;

    /**
     * Date of birth (Y-m-d) (Individual/Birthdate) - optional.
     *
     * @var \DateTime|string|null
     */
    public $birthdate;

    /**
     * Loyalty program account(s) - optional.
     *
     * @var LoyaltyProgramAccount[]|null
     */
    public $loyaltyProgramAccounts;
}
