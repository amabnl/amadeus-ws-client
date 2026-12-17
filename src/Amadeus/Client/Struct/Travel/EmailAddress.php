<?php

namespace Amadeus\Client\Struct\Travel;

/**
 * EmailAddress
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class EmailAddress
{
    /**
     * @var string
     */
    public $EmailAddressText;

    /**
     * @param string $emailAddressText
     */
    public function __construct($emailAddressText)
    {
        $this->EmailAddressText = $emailAddressText;
    }
}
