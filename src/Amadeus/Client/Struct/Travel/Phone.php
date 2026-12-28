<?php

namespace Amadeus\Client\Struct\Travel;

/**
 * Phone
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class Phone
{
    /**
     * @var string
     */
    public $LabelText;

    /**
     * @var string
     */
    public $PhoneNumber;

    /**
     * @param string $phoneNumber
     * @param string $labelText
     */
    public function __construct($phoneNumber, $labelText = 'Home')
    {
        $this->LabelText = $labelText;
        $this->PhoneNumber = $phoneNumber;
    }
}
