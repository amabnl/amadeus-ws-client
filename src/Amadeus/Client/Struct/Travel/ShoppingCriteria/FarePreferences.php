<?php

namespace Amadeus\Client\Struct\Travel\ShoppingCriteria;

/**
 * FarePreferences
 *
 * PreferencesContext is an XML attribute (see PreferenceAttrGroup in the WSDL).
 *
 * @package Amadeus\Client\Struct\Travel\ShoppingCriteria
 */
class FarePreferences
{
    /**
     * @var string
     */
    public $PreferencesContext;

    /**
     * @param string $preferencesContext
     */
    public function __construct($preferencesContext)
    {
        $this->PreferencesContext = $preferencesContext;
    }
}
