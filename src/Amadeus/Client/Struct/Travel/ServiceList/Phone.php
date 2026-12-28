<?php

namespace Amadeus\Client\Struct\Travel\ServiceList;

/**
 * Phone
 *
 * Telephone contact (PhoneType).
 *
 * @package Amadeus\Client\Struct\Travel\ServiceList
 */
class Phone
{
    /**
     * @var string|null
     */
    public $LabelText;

    /**
     * @var string
     */
    public $PhoneNumber;

    /**
     * @param string $phoneNumber
     * @param string|null $labelText
     */
    public function __construct($phoneNumber, $labelText = null)
    {
        if ($labelText !== null) {
            $this->LabelText = $labelText;
        }

        $this->PhoneNumber = $phoneNumber;
    }
}
