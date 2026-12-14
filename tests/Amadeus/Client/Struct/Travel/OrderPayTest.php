<?php
/**
 * amadeus-ws-client
 *
 * Copyright 2015 Amadeus Benelux NV
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @package Amadeus
 * @license https://opensource.org/licenses/Apache-2.0 Apache 2.0
 */

namespace Test\Amadeus\Client\Struct\Travel;

use Amadeus\Client\RequestOptions\TravelOrderPayOptions;
use Amadeus\Client\Struct\Travel\OrderPay;
use Test\Amadeus\BaseTestCase;

/**
 * OrderPayTest
 *
 * @package Test\Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class OrderPayTest extends BaseTestCase
{
    public function testCanMakeOrderPay()
    {
        $opt = new TravelOrderPayOptions([
            'orderId' => 'AA12345',
            'ownerCode' => 'AA',
            'amount' => 249.45,
            'currencyCode' => 'USD',
            'type' => TravelOrderPayOptions::PAYMENT_TYPE_CASH,
        ]);

        $message = new OrderPay($opt);

        $this->assertEquals('unused', $message->Party->Sender->TravelAgency->AgencyID);
        $this->assertEquals('unused', $message->Party->Sender->TravelAgency->PseudoCityID);

        $this->assertTrue($message->Request->PaymentInfo->PaymentMethod->Cash->CashInd);
        $this->assertEquals(249.45, $message->Request->PaymentInfo->Amount->_);
        $this->assertEquals('USD', $message->Request->PaymentInfo->Amount->CurCode);
        $this->assertEquals('CA', $message->Request->PaymentInfo->TypeCode);
        $this->assertEquals('AA12345', $message->Request->Order->OrderID);
        $this->assertEquals('AA', $message->Request->Order->OwnerCode);

        $this->assertNull($message->Request->PaymentInfo->PaymentMethod->PaymentCard);
        $this->assertNull($message->Request->PaymentInfo->PayerContactInfo);
        $this->assertNull($message->Request->PaymentInfo->SecurePaymentVersion2);
    }

    public function testCanMakeOrderPayWithCreditCard()
    {
        $opt = new TravelOrderPayOptions([
            'orderId' => 'AA12345',
            'ownerCode' => 'AA',
            'amount' => 249.45,
            'currencyCode' => 'USD',
            'type' => TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD,
            'cardVendorCode' => 'VI',
            'cardNumber' => '4111111111111111',
            'seriesCode' => '123',
            'cardHolderName' => 'JOHN DOE',
            'expirationDate' => '1229',
            'paymentTrxChannelCode' => 'MO',
            'payerFirstName' => 'John',
            'payerLastName' => 'Doe',
            'payerEmail' => 'john.doe@example.com',
            'cardHolderAddress' => [
                'street' => '1 Main Street',
                'building' => 'Suite 100',
                'postalCode' => '10001',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'United States',
                'countryCode' => 'US',
            ],
        ]);

        $message = new OrderPay($opt);

        $paymentInfo = $message->Request->PaymentInfo;

        $this->assertEquals('CC', $paymentInfo->TypeCode);
        $this->assertEquals(249.45, $paymentInfo->Amount->_);
        $this->assertEquals('USD', $paymentInfo->Amount->CurCode);
        $this->assertNull($paymentInfo->PaymentMethod->Cash);

        $card = $paymentInfo->PaymentMethod->PaymentCard;
        $this->assertInstanceOf(OrderPay\PaymentCard::class, $card);
        $this->assertEquals('VI', $card->CreditCardVendorCode);
        $this->assertEquals('4111111111111111', $card->CardNumber);
        $this->assertEquals('123', $card->SeriesCode);
        $this->assertEquals('JOHN DOE', $card->CardIssuerName);
        $this->assertEquals('1229', $card->ExpirationDate);

        $address = $card->CardholderContactInfo;
        $this->assertInstanceOf(OrderPay\CardholderContactInfo::class, $address);
        $this->assertEquals('AddressAtOrigin', $address->LabelText);
        $this->assertEquals('1 Main Street', $address->StreetText);
        $this->assertEquals('Suite 100', $address->BuildingRoomText);
        $this->assertEquals('10001', $address->PostalCode);
        $this->assertEquals('New York', $address->CityName);
        $this->assertEquals('NY', $address->CountrySubDivisionName);
        $this->assertEquals('United States', $address->CountryName);
        $this->assertEquals('US', $address->CountryCode);

        $this->assertEquals('John', $paymentInfo->PayerContactInfo->Individual->GivenName);
        $this->assertEquals('Doe', $paymentInfo->PayerContactInfo->Individual->Surname);
        $this->assertEquals('john.doe@example.com', $paymentInfo->PayerContactInfo->EmailAddress->EmailAddressText);

        $this->assertEquals('MO', $paymentInfo->SecurePaymentVersion2->PaymentTrxChannelCode);

        $this->assertEquals('AA12345', $message->Request->Order->OrderID);
        $this->assertEquals('AA', $message->Request->Order->OwnerCode);
    }

    public function testCanMakeOrderPayWithCreditCardMinimalData()
    {
        $opt = new TravelOrderPayOptions([
            'orderId' => 'AA12345',
            'ownerCode' => 'AA',
            'amount' => 249.45,
            'currencyCode' => 'USD',
            'type' => TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD,
            'cardVendorCode' => 'CA',
            'cardNumber' => '5555555555554444',
            'cardHolderName' => 'JOHN DOE',
            'expirationDate' => '1229',
            'payerEmail' => 'john.doe@example.com',
        ]);

        $message = new OrderPay($opt);

        $paymentInfo = $message->Request->PaymentInfo;
        $card = $paymentInfo->PaymentMethod->PaymentCard;

        $this->assertEquals('CA', $card->CreditCardVendorCode);
        $this->assertEquals('5555555555554444', $card->CardNumber);
        $this->assertNull($card->SeriesCode);
        $this->assertNull($card->CardholderContactInfo);

        $this->assertNull($paymentInfo->PayerContactInfo);
        $this->assertNull($paymentInfo->SecurePaymentVersion2);
    }

    public function testCanMakeOrderPayWithCreditCardPayerWithoutEmail()
    {
        $opt = new TravelOrderPayOptions([
            'orderId' => 'AA12345',
            'ownerCode' => 'AA',
            'amount' => 249.45,
            'currencyCode' => 'USD',
            'type' => TravelOrderPayOptions::PAYMENT_TYPE_CREDIT_CARD,
            'cardVendorCode' => 'AX',
            'cardNumber' => '378282246310005',
            'cardHolderName' => 'JOHN DOE',
            'expirationDate' => '1229',
            'payerLastName' => 'Doe',
            'cardHolderAddress' => [
                'city' => 'New York',
                'countryCode' => 'US',
            ],
        ]);

        $message = new OrderPay($opt);

        $paymentInfo = $message->Request->PaymentInfo;

        $this->assertNull($paymentInfo->PayerContactInfo->Individual->GivenName);
        $this->assertEquals('Doe', $paymentInfo->PayerContactInfo->Individual->Surname);
        $this->assertNull($paymentInfo->PayerContactInfo->EmailAddress);

        $address = $paymentInfo->PaymentMethod->PaymentCard->CardholderContactInfo;
        $this->assertEquals('New York', $address->CityName);
        $this->assertEquals('US', $address->CountryCode);
        $this->assertNull($address->StreetText);
        $this->assertNull($address->PostalCode);
    }
}
