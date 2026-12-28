==================================
Samples for NDC methods (Travel_*)
==================================

.. contents::

-----------------
Travel_OfferPrice
-----------------

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel as RequestOptions;
    use Amadeus\Client\RequestOptions\TravelOfferPriceOptions;

    $opt = new TravelOfferPriceOptions([
        'dataLists' => [
            new RequestOptions\DataList([
                'paxList' => new RequestOptions\PaxList([
                    'pax' => [
                        new RequestOptions\Pax([
                            'paxId' => 'T1',
                            'ptc' => 'ADT',
                        ])
                    ],
                ]),
            ]),
        ],
        'pricedOffer' => new RequestOptions\PricedOffer([
            'selectedOffer' => new RequestOptions\SelectedOffer([
                'offerRefID' => 'OfferRef1',
                'ownerCode' => 'AA',
                'shoppingResponseRefID' => 'ShopRef1',
                'selectedOfferItems' => [
                    new RequestOptions\SelectedOfferItem([
                        'offerItemRefId' => 'ItemRef1',
                        'paxRefId' => [
                            'T1',
                        ],
                    ]),
                ],
            ]),
        ]),
    ]);

    $response = $client->travelOfferPrice($opt);

Shopping criteria
=================

Optional ``shoppingCriteria`` (sent as ``Request/ShoppingCriteria``). Each part is optional:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel as RequestOptions;

    'shoppingCriteria' => new RequestOptions\ShoppingCriteria([
        'farePreferences' => new RequestOptions\FarePreferences([
            'preferencesContext' => 'Upsell',
        ]),
        'marginCriteria' => new RequestOptions\MarginCriteria([
            'csxId' => 'CSX1',
            'modelId' => 'MODEL1',
        ]),
        'paymentCardCriteria' => new RequestOptions\PaymentCardCriteria([
            'cardTypeCode' => 'VI',
            'issuerIdentificationNumber' => '411111',
        ]),
        'existingOrderCriteria' => new RequestOptions\ExistingOrderCriteria([
            'paxRefId' => 'T1',
            'orderId' => 'AA12345',
        ]),
    ]),

------------------
Travel_OrderCreate
------------------

Very similar to Travel_OfferPrice but with small differences:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel as RequestOptions;
    use Amadeus\Client\RequestOptions\TravelOrderCreateOptions;

    $opt = new TravelOrderCreateOptions([
        'dataLists' => [
            new RequestOptions\DataList([
                'paxList' => new RequestOptions\PaxList([
                    'pax' => [
                      new RequestOptions\Pax([
                          'paxId' => 'T1',
                          'ptc' => 'ADT',
                          'dob' => new \DateTime('1990-01-01'),
                          'genderCode' => 'M',
                          'firstName' => 'John',
                          'lastName' => 'Doe',
                          'phoneNumber' => '5552225555',
                          'email' => 'example@test.com',
                          'passengerContactRefused' => true,
                      ])
                    ],
                ]),
            ]),
        ],
        'pricedOffer' => new RequestOptions\PricedOffer([
            'selectedOffer' => new RequestOptions\SelectedOffer([
                'offerRefID' => 'OfferRef1',
                'ownerCode' => 'AA',
                'shoppingResponseRefID' => 'ShopRef1',
                'selectedOfferItems' => [
                    new RequestOptions\SelectedOfferItem([
                        'offerItemRefId' => 'ItemRef1',
                        'paxRefId' => [
                            'T1',
                        ],
                    ]),
                ],
            ]),
        ]),
    ]);

    $response = $client->travelOrderCreate($opt);

Passenger identity documents
============================

Identity documents (passport, ID card, ...) can be added to each passenger with ``identityDocs``.
``identityDocID`` and ``identityDocTypeCode`` are mandatory, all other fields are optional.
Dates accept a ``\DateTime`` or a ``Y-m-d`` string:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel as RequestOptions;

    new RequestOptions\Pax([
        'paxId' => 'T1',
        'ptc' => 'ADT',
        'dob' => new \DateTime('1990-01-01'),
        'genderCode' => 'M',
        'firstName' => 'John',
        'lastName' => 'Doe',
        'identityDocs' => [
            new RequestOptions\IdentityDoc([
                'identityDocID' => 'P1234567',
                'identityDocTypeCode' => 'PT',
                'issuingCountryCode' => 'SA',
                'citizenshipCountryCode' => 'SA',
                'givenName' => 'John',
                'surname' => 'Doe',
                'issueDate' => new \DateTime('2020-05-01'),
                'expiryDate' => '2030-04-30',
                'birthdate' => new \DateTime('1990-01-01'),
                'genderCode' => 'M',
            ]),
        ],
    ]);


--------------------
Travel_OrderRetrieve
--------------------

Basic Request
=============

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelOrderRetrieveOptions;

    $opt = new TravelOrderRetrieveOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
    ]);

    $response = $client->travelOrderRetrieve($opt);

Specify Sender/TravelAgency
===========================

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel;
    use Amadeus\Client\RequestOptions\TravelOrderRetrieveOptions;

    $opt = new TravelOrderRetrieveOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
        'party' => new Travel\Party([
            'sender' => new Travel\Sender([
                'travelAgency' => new Travel\TravelAgency([
                    'agencyId' => '123456',
                    'pseudoCityId' => 'NYCXXXX',
                ]),
            ]),
        ]),
    ]);

    $response = $client->travelOrderRetrieve($opt);

---------------
Travel_OrderPay
---------------

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelOrderPayOptions;

    $opt = new TravelOrderPayOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
        'amount' => 249.45,
        'currencyCode' => 'USD',
        'type' => TravelOrderPayOptions::PAYMENT_TYPE_CASH,
    ]);

    $response = $client->travelOrderPay($opt);

Pay with a credit card (``seriesCode``, payer details, ``paymentTrxChannelCode`` and ``cardHolderAddress`` are optional):

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelOrderPayOptions;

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

    $response = $client->travelOrderPay($opt);

------------------
Travel_OrderCancel
------------------

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelOrderCancelOptions;

    $opt = new TravelOrderCancelOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
    ]);

    $response = $client->travelOrderCancel($opt);

-----------------------
Travel_SeatAvailability
-----------------------

After pricing

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelSeatAvailabilityOptions;

    $opt = new TravelSeatAvailabilityOptions([
        'ownerCode' => 'AA12345',
        'offerItemId' => 'AA',
        'shoppingResponseId' => 'Pr_Re-sponseID_00',
    ]);

    $response = $client->travelSeatAvailability($opt);

After booking

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelSeatAvailabilityOptions;

    $opt = new TravelSeatAvailabilityOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
    ]);

    $response = $client->travelSeatAvailability($opt);

With passenger details (optional ``paxs``, sent as ``Request/Paxs``):

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel;
    use Amadeus\Client\RequestOptions\TravelSeatAvailabilityOptions;

    $opt = new TravelSeatAvailabilityOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
        'paxs' => [
            new Travel\SeatAvailability\Pax([
                'paxId' => 'PAX1',
                'ptc' => 'ADT',
                'birthdate' => new \DateTime('1990-01-01'),
                'titleName' => 'MR',
                'givenName' => 'John',
                'surname' => 'Doe',
                'genderCode' => 'M',
                'phoneNumber' => '5552225555',
                'phoneLabel' => 'Mobile',
                'email' => 'john.doe@example.com',
                'identityDocs' => [
                    new Travel\IdentityDoc([
                        'identityDocID' => 'P1234567',
                        'identityDocTypeCode' => 'PT',
                        'expiryDate' => '2030-04-30',
                    ]),
                ],
            ]),
        ],
    ]);

    $response = $client->travelSeatAvailability($opt);

------------------
Travel_ServiceList
------------------

After pricing

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelServiceListOptions;

    $opt = new TravelServiceListOptions([
        'ownerCode' => 'AA',
        'offerId' => '1A_TPID_CiESG1NQMUYtMTQxOAI=',
        'offerItemId' => '1A_TPID_CAESH-VNQMUYS0x',
        'shoppingResponseId' => 'SP1F-14193187327050054900',
        'serviceId' => 1
    ]);

    $response = $client->travelServiceList($opt);

After booking

.. code-block:: php

    use Amadeus\Client\RequestOptions\TravelServiceListOptions;

    $opt = new TravelServiceListOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
    ]);

    $response = $client->travelServiceList($opt);

------------------
Travel_OrderChange
------------------

Seat Request
============

For more information about seat assignment flow please reach Amadeus developers portal for complete documentation.
Here need to use offer item data from Travel_SeatAvailability response:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel;
    use Amadeus\Client\RequestOptions\TravelOrderChangeOptions;

    $orderChangeOptions = new TravelOrderChangeOptions([
        'updateOrderItem' => new Travel\OrderChange\UpdateOrderItem([
            'offer' => new Travel\SelectedOffer([
                'offerRefID' => '1A_TPID_CiESG1NQMUYtMTQxOAI=', // $seatAvailabilityResponse->ALaCarteOffer->OfferID
                'ownerCode' => 'AA', // $seatAvailabilityResponse->ALaCarteOffer->OwnerCode
                'shoppingResponseRefID' => 'SP1F-14193187327050054900', // $seatAvailabilityResponse->ShoppingResponse->ResponseID
                'selectedOfferItems' => [
                    new Travel\SelectedOfferItem([
                        'offerItemRefId' => '1A_TPID_CAESH-VNQMUYS0x', // $seatAvailabilityResponse->ALaCarteOffer->ALaCarteOfferItem->OfferItemID
                        'paxRefId' => 'T1', // your pax ref (should match one from dataLists->paxList)
                        'selectedAlaCarteOfferItem' => [
                            new Travel\SelectedAlaCarteOfferItem([
                                'quantity' => 1,
                            ]),
                        ],
                        'selectedSeat' => new Travel\SelectedSeat([
                            'column' => 'A',
                            'rowNumber' => 12,
                        ]),
                    ]),
                ],
            ]),
        ]),
        'dataLists' => [
            new Travel\DataList([
                'paxList' => new Travel\PaxList([
                    'pax' => [
                        new Travel\Pax([ // your traveler data
                            'paxId' => 'T1',
                            'ptc' => 'ADT',
                            'genderCode' => 'M',
                            'dob' => new \DateTime('1994-01-01'),
                            'firstName' => 'John',
                            'lastName' => 'Doe',
                        ]),
                    ],
                ]),
            ]),
        ],
        'ownerCode' => 'AA12345',
        'offerItemId' => 'AA',
    ]);

    $response = $client->travelOrderChange($orderChangeOptions);

Pay for the added items
=======================

When the order is already paid or ticketed, the added items can be paid in the same request with ``paymentInfo``.
Use ``PaymentInfo::TYPE_CASH`` or ``PaymentInfo::TYPE_CREDIT_CARD``. For a card, ``seriesCode``,
``paymentTrxChannelCode``, payer details and ``cardHolderAddress`` are optional:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel;
    use Amadeus\Client\RequestOptions\TravelOrderChangeOptions;

    $orderChangeOptions = new TravelOrderChangeOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
        'updateOrderItem' => new Travel\OrderChange\UpdateOrderItem([
            'offer' => new Travel\SelectedOffer([
                // ... offer to add, see "Seat Request" above
            ]),
        ]),
        'dataLists' => [
            new Travel\DataList([
                'paxList' => new Travel\PaxList([
                    'pax' => [
                        new Travel\Pax([
                            'paxId' => 'T1',
                            'ptc' => 'ADT',
                        ]),
                    ],
                ]),
            ]),
        ],
        'paymentInfo' => new Travel\OrderChange\PaymentInfo([
            'type' => Travel\OrderChange\PaymentInfo::TYPE_CREDIT_CARD,
            'amount' => 60.00,
            'currencyCode' => 'USD',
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
                'postalCode' => '10001',
                'city' => 'New York',
                'countryCode' => 'US',
            ],
        ]),
    ]);

    $response = $client->travelOrderChange($orderChangeOptions);

Several A-La-Carte offers at once
=================================

``offer`` also accepts a list of offers, e.g. a seat offer from Travel_SeatAvailability and a
service offer from Travel_ServiceList. ``paxRefId`` accepts one or several passenger references:

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel;
    use Amadeus\Client\RequestOptions\TravelOrderChangeOptions;

    $orderChangeOptions = new TravelOrderChangeOptions([
        'orderId' => 'AA12345',
        'ownerCode' => 'AA',
        'updateOrderItem' => new Travel\OrderChange\UpdateOrderItem([
            'offer' => [
                new Travel\SelectedOffer([ // seat offer from Travel_SeatAvailability
                    'offerRefID' => 'SEAT-OFFER-1',
                    'ownerCode' => 'AA',
                    'shoppingResponseRefID' => 'SEAT-SHOP-1',
                    'selectedOfferItems' => [
                        new Travel\SelectedOfferItem([
                            'offerItemRefId' => 'SEAT-ITEM-1',
                            'paxRefId' => 'T1',
                            'selectedSeat' => new Travel\SelectedSeat([
                                'column' => 'A',
                                'rowNumber' => 12,
                            ]),
                        ]),
                    ],
                ]),
                new Travel\SelectedOffer([ // service offer from Travel_ServiceList
                    'offerRefID' => 'SRV-OFFER-1',
                    'ownerCode' => 'AA',
                    'shoppingResponseRefID' => 'SRV-SHOP-1',
                    'selectedOfferItems' => [
                        new Travel\SelectedOfferItem([
                            'offerItemRefId' => 'SRV-ITEM-1',
                            'paxRefId' => ['T1', 'T2'],
                            'selectedAlaCarteOfferItem' => new Travel\SelectedAlaCarteOfferItem([
                                'quantity' => 1,
                            ]),
                        ]),
                    ],
                ]),
            ],
        ]),
    ]);

    $response = $client->travelOrderChange($orderChangeOptions);


------------------
Travel_OrderReshop
------------------

The ``Travel_OrderReshop`` transaction passes new shopping requests to an airline in
order to replace an existing Order (or Order Items), reprice an Order, or reuse a
ticket. The airline responds with product offers within the context of the existing
Order (typically followed by a ``Travel_OrderChange`` or ``Travel_OrderCancel``).

Only ``orderItemRefId`` is mandatory. The ``UpdateOrder`` action is optional: provide
one of ``repriceOrder``, ``reshopOrder`` or ``reuseTickets`` and it will be emitted as
the (mutually exclusive) ``UpdateOrder`` choice.

Reshop an Order by requesting new flights (Origin/Destination)
==============================================================

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel\OrderReshop;
    use Amadeus\Client\RequestOptions\TravelOrderReshopOptions;

    $orderReshopOptions = new TravelOrderReshopOptions([
        'orderItemRefId' => 'OITEM-1', // reference of the existing Order Item to reshop
        'orderActionContextText' => 'REA', // PADIS codeset REA giving context for the change
        'bookingRefs' => [
            new OrderReshop\BookingRef([
                'bookingId' => 'ABC123',
                'typeCode' => '6',
                'bookingEntityAirlineDesigCode' => '6X',
            ]),
        ],
        'reshopOrder' => new OrderReshop\ReshopOrder([
            'addOfferItems' => new OrderReshop\AddOfferItems([
                'paxs' => [
                    new OrderReshop\Pax([
                        'paxId' => 'PAX1',
                        'ptc' => 'ADT',
                    ]),
                ],
                'flightRequest' => new OrderReshop\FlightRequest([
                    'originDestRequests' => [
                        new OrderReshop\OriginDestRequest([
                            'originStationCode' => 'BRU',
                            'originDate' => new \DateTime('2025-06-01'),
                            'destStationCode' => 'JFK',
                        ]),
                    ],
                ]),
            ]),
        ]),
    ]);

    $response = $client->travelOrderReshop($orderReshopOptions);

Delete an Order Item
====================

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel\OrderReshop;
    use Amadeus\Client\RequestOptions\TravelOrderReshopOptions;

    $orderReshopOptions = new TravelOrderReshopOptions([
        'orderItemRefId' => 'OITEM-1',
        'reshopOrder' => new OrderReshop\ReshopOrder([
            'deleteOrderItems' => [
                // a plain OrderItemRefID string ...
                'OITEM-9',
                // ... or a DeleteOrderItem retaining specific services
                new OrderReshop\DeleteOrderItem([
                    'orderItemRefId' => 'OITEM-10',
                    'retainServiceId' => ['SVC-1', 'SVC-2'],
                ]),
            ],
        ]),
    ]);

    $response = $client->travelOrderReshop($orderReshopOptions);

Reprice the entire Order
========================

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel\OrderReshop;
    use Amadeus\Client\RequestOptions\TravelOrderReshopOptions;

    $orderReshopOptions = new TravelOrderReshopOptions([
        'orderItemRefId' => 'OITEM-1',
        // omit RepriceOrder->orderItemRefId to reprice the whole Order,
        // or provide it to reprice a single Order Item.
        'repriceOrder' => new OrderReshop\RepriceOrder([]),
    ]);

    $response = $client->travelOrderReshop($orderReshopOptions);

Reuse the credit of a retained ticket
=====================================

.. code-block:: php

    use Amadeus\Client\RequestOptions\Travel\OrderReshop;
    use Amadeus\Client\RequestOptions\TravelOrderReshopOptions;

    $orderReshopOptions = new TravelOrderReshopOptions([
        'orderItemRefId' => 'OITEM-1',
        'reuseTickets' => [
            new OrderReshop\ReuseTicket([
                'ticketNumber' => '1234567890123',
                'paxId' => 'PAX1',
            ]),
        ],
    ]);

    $response = $client->travelOrderReshop($orderReshopOptions);
