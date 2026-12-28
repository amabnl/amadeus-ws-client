<?php

namespace Amadeus\Client\Struct\Travel\OrderChange;

/**
 * ContactInfoType of AMA_TravelOrderChangeRQ (payer / card holder contact)
 */
class ContactInfo
{
    public $Individual;

    public $PostalAddress;

    public $EmailAddress;

    public function __construct($firstName = null, $lastName = null, $email = null)
    {
        if ($lastName) {
            $this->Individual = new \stdClass();
            if ($firstName) {
                $this->Individual->GivenName = $firstName;
            }
            $this->Individual->Surname = $lastName;
        }

        if ($email) {
            $this->EmailAddress = new \stdClass();
            $this->EmailAddress->EmailAddressText = $email;
        }
    }

    /**
     * @param array{street?: string, building?: string, postalCode?: string, city?: string, state?: string, country?: string, countryCode?: string} $address
     */
    public static function withPostalAddress(array $address)
    {
        $contactInfo = new self();
        $contactInfo->PostalAddress = (object) array_filter([
            'LabelText' => 'AddressAtOrigin',
            'StreetText' => $address['street'] ?? null,
            'BuildingRoomText' => $address['building'] ?? null,
            'PostalCode' => $address['postalCode'] ?? null,
            'CityName' => $address['city'] ?? null,
            'CountrySubDivisionName' => $address['state'] ?? null,
            'CountryName' => $address['country'] ?? null,
            'CountryCode' => $address['countryCode'] ?? null,
        ], static function ($value) {
            return $value !== null && $value !== '';
        });

        return $contactInfo;
    }
}
