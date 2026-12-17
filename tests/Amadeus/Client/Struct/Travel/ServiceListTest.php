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

use Amadeus\Client\RequestOptions\Travel\ServiceList\OfferItem as RequestOfferItem;
use Amadeus\Client\RequestOptions\TravelServiceListOptions;
use Amadeus\Client\Struct\Travel\ServiceList;
use Test\Amadeus\BaseTestCase;

/**
 * ServiceListTest
 *
 * @package Test\Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class ServiceListTest extends BaseTestCase
{
    public function testCanMakeServiceListStructBasedOnOrder(): void
    {
        $opt = new TravelServiceListOptions([
            'orderId' => 'AA12345',
            'ownerCode' => 'AA',
        ]);

        $message = new ServiceList($opt);

        $this->assertEquals('AA12345', $message->Request->CoreRequest->Order->OrderID);
        $this->assertEquals('AA', $message->Request->CoreRequest->Order->OwnerCode);
    }

    public function testCanMakeServiceListStructBasedOnOffer(): void
    {
        $opt = new TravelServiceListOptions([
            'ownerCode' => 'AA',
            'offerId' => '1A_TPID_CiESG1NQMUYtMTQxOAI=',
            'offerItemId' => '1A_TPID_CAESH-VNQMUYS0x',
            'shoppingResponseId' => 'SP1F-14193187327050054900',
            'serviceId' => 1,
        ]);

        $message = new ServiceList($opt);

        $this->assertEquals('SP1F-14193187327050054900', $message->Request->ShoppingResponse->ShoppingResponseID);
        $this->assertEquals('AA', $message->Request->CoreRequest->Offer->OwnerCode);
        $this->assertEquals('1A_TPID_CiESG1NQMUYtMTQxOAI=', $message->Request->CoreRequest->Offer->OfferID);
        $this->assertCount(1, $message->Request->CoreRequest->Offer->OfferItem);
        $this->assertEquals('AA', $message->Request->CoreRequest->Offer->OfferItem[0]->OwnerCode);
        $this->assertEquals('1A_TPID_CAESH-VNQMUYS0x', $message->Request->CoreRequest->Offer->OfferItem[0]->OfferItemID);
        $this->assertCount(1, $message->Request->CoreRequest->Offer->OfferItem[0]->Service);
        $this->assertEquals(1, $message->Request->CoreRequest->Offer->OfferItem[0]->Service[0]->ServiceID);
    }

    public function testCanMakeServiceListStructBasedOnRepeatableOfferItems(): void
    {
        $opt = new TravelServiceListOptions([
            'offerId' => 'XAmadeus11',
            'ownerCode' => '6X',
            'offerItems' => [
                [
                    'offerItemId' => 'XAmadeus11-1',
                    'serviceId' => 'SRV1',
                ],
                [
                    'offerItemId' => 'XAmadeus11-2',
                    'serviceId' => 'SRV2',
                ],
            ],
        ]);

        $message = new ServiceList($opt);

        $this->assertEquals('XAmadeus11', $message->Request->CoreRequest->Offer->OfferID);
        $this->assertEquals('6X', $message->Request->CoreRequest->Offer->OwnerCode);
        $this->assertCount(2, $message->Request->CoreRequest->Offer->OfferItem);

        $this->assertEquals('XAmadeus11-1', $message->Request->CoreRequest->Offer->OfferItem[0]->OfferItemID);
        $this->assertCount(1, $message->Request->CoreRequest->Offer->OfferItem[0]->Service);
        $this->assertEquals('SRV1', $message->Request->CoreRequest->Offer->OfferItem[0]->Service[0]->ServiceID);

        $this->assertEquals('XAmadeus11-2', $message->Request->CoreRequest->Offer->OfferItem[1]->OfferItemID);
        $this->assertCount(1, $message->Request->CoreRequest->Offer->OfferItem[1]->Service);
        $this->assertEquals('SRV2', $message->Request->CoreRequest->Offer->OfferItem[1]->Service[0]->ServiceID);
    }

    public function testCanMakeServiceListStructWithOptionsObjects(): void
    {
        $opt = new TravelServiceListOptions([
            'offerId' => 'XAmadeus11',
            'ownerCode' => '6X',
            'offerItems' => [
                new RequestOfferItem([
                    'offerItemId' => 'XAmadeus11-1',
                    'ownerCode' => '6X',
                    'serviceIds' => ['SRV1', 'SRV2'],
                ]),
            ],
        ]);

        $message = new ServiceList($opt);

        $this->assertCount(1, $message->Request->CoreRequest->Offer->OfferItem);
        $this->assertEquals('XAmadeus11-1', $message->Request->CoreRequest->Offer->OfferItem[0]->OfferItemID);
        $this->assertEquals('6X', $message->Request->CoreRequest->Offer->OfferItem[0]->OwnerCode);
        $this->assertCount(2, $message->Request->CoreRequest->Offer->OfferItem[0]->Service);
        $this->assertEquals('SRV1', $message->Request->CoreRequest->Offer->OfferItem[0]->Service[0]->ServiceID);
        $this->assertEquals('SRV2', $message->Request->CoreRequest->Offer->OfferItem[0]->Service[1]->ServiceID);
    }

    public function testInvalidArgumentExceptionThrownWhenWrongArgumentsCombinationPassed(): void
    {
        $opt = new TravelServiceListOptions([
            'offerItemId' => '1A_TPID_CAESH-VNQMUYS0x',
            'orderId' => 'AA12345',
            'shoppingResponseId' => 'SP1F-14193187327050054900',
        ]);

        $this->expectException(\InvalidArgumentException::class);

        new ServiceList($opt);
    }
}
