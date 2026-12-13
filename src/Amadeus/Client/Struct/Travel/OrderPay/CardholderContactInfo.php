<?php

namespace Amadeus\Client\Struct\Travel\OrderPay;

class CardholderContactInfo
{
    /** @var string|null */
    public $LabelText = 'AddressAtOrigin';

    /** @var string|null */
    public $StreetText;

    /** @var string|null */
    public $BuildingRoomText;

    /** @var string|null */
    public $PostalCode;

    /** @var string|null */
    public $CityName;

    /** @var string|null */
    public $CountrySubDivisionName;

    /** @var string|null */
    public $CountryName;

    /** @var string|null */
    public $CountryCode;

    public function __construct(array $address)
    {
        $this->StreetText = $address['street'] ?? null;
        $this->BuildingRoomText = $address['building'] ?? null;
        $this->PostalCode = $address['postalCode'] ?? null;
        $this->CityName = $address['city'] ?? null;
        $this->CountrySubDivisionName = $address['state'] ?? null;
        $this->CountryName = $address['country'] ?? null;
        $this->CountryCode = $address['countryCode'] ?? null;
    }
}
