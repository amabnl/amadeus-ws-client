<?php

namespace Amadeus\Client\Struct\Travel\ServiceList;

/**
 * Individual
 *
 * A single human being (IndividualType). All nodes are optional and emitted
 * only when supplied, following the XSD element order (GenderCode, TitleName,
 * GivenName, Surname, Birthdate).
 *
 * @package Amadeus\Client\Struct\Travel\ServiceList
 */
class Individual
{
    /**
     * @var string|null
     */
    public $GenderCode;

    /**
     * @var string|null
     */
    public $TitleName;

    /**
     * @var string|null
     */
    public $GivenName;

    /**
     * @var string|null
     */
    public $Surname;

    /**
     * @var string|null
     */
    public $Birthdate;

    /**
     * @param string|null $genderCode
     * @param string|null $titleName
     * @param string|null $givenName
     * @param string|null $surname
     * @param string|null $birthdate
     */
    public function __construct($genderCode, $titleName, $givenName, $surname, $birthdate)
    {
        if ($genderCode !== null) {
            $this->GenderCode = $genderCode;
        }

        if ($titleName !== null) {
            $this->TitleName = $titleName;
        }

        if ($givenName !== null) {
            $this->GivenName = $givenName;
        }

        if ($surname !== null) {
            $this->Surname = $surname;
        }

        if ($birthdate !== null) {
            $this->Birthdate = $birthdate instanceof \DateTimeInterface ? $birthdate->format('Y-m-d') : $birthdate;
        }
    }
}
