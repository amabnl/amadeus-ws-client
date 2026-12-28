<?php

namespace Amadeus\Client\RequestOptions\Travel;

use Amadeus\Client\LoadParamsFromArray;

class Pax extends LoadParamsFromArray
{
    /**
     * @var string
     */
    public $paxId;

    /**
     * @var string
     */
    public $ptc;

    /**
     * @var \DateTime
     */
    public $dob;

    /**
     * @var string
     */
    public $genderCode;

    /**
     * @var string
     */
    public $firstName;

    /**
     * @var string
     */
    public $lastName;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * Phone label (e.g. Home, Work, Mobile). Defaults to Home.
     *
     * @var string|null
     */
    public $phoneLabel;

    /**
     * @var string
     */
    public $email;

    /**
     * Email address label (e.g. HOME, WORK). Defaults to HOME.
     *
     * @var string|null
     */
    public $emailLabel;

    /**
     * @var bool
     */
    public $passengerContactRefused;

    /**
     * @var string|null
     */
    public $paxRefId;

    /**
     * Identity document(s) - optional.
     *
     * @var IdentityDoc[]|null
     */
    public $identityDocs;
}
