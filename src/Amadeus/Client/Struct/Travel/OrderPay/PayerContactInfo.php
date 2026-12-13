<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

class PayerContactInfo
{
    /** @var object */
    public $Individual;

    /** @var object|null */
    public $EmailAddress;

    public function __construct($firstName, $lastName, $email = null)
    {
        $this->Individual = new \stdClass();
        $this->Individual->GivenName = $firstName;
        $this->Individual->Surname = $lastName;

        if ($email) {
            $this->EmailAddress = new \stdClass();
            $this->EmailAddress->EmailAddressText = $email;
        }
    }
}
