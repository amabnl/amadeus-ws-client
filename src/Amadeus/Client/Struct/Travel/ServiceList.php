<?php

namespace Amadeus\Client\Struct\Travel;

use Amadeus\Client\RequestOptions\Travel\ServiceList\OfferItem as RequestOfferItem;
use Amadeus\Client\RequestOptions\Travel\ServiceList\Pax as RequestPax;
use Amadeus\Client\RequestOptions\Travel\ServiceList\Service as RequestService;
use Amadeus\Client\RequestOptions\TravelServiceListOptions;
use Amadeus\Client\Struct\BaseWsMessage;
use Amadeus\Client\Struct\Travel\ServiceList\Offer;
use Amadeus\Client\Struct\Travel\ServiceList\OfferItem;
use Amadeus\Client\Struct\Travel\ServiceList\Pax;
use Amadeus\Client\Struct\Travel\ServiceList\Paxs;
use Amadeus\Client\Struct\Travel\ServiceList\Service;

/**
 * Travel_ServiceList message structure
 *
 * @package Amadeus\Client\Struct\Travel
 * @author Artem Zakharchenko <artz.relax@gmail.com>
 */
class ServiceList extends BaseWsMessage
{
    /**
     * @var Party
     */
    public $Party;

    /**
     * @var ServiceList\Request
     */
    public $Request;

    public function __construct(TravelServiceListOptions $options)
    {
        $this->Party = new Party($options->party);

        $coreRequest = new ServiceList\CoreRequest();

        $offerItems = $this->createOfferItems($options);

        if (($orderId = $options->orderId) && ($ownerCode = $options->ownerCode)) {
            $coreRequest->setOrder(
                new Order(
                    $orderId,
                    $ownerCode
                )
            );
        } elseif (($offerId = $options->offerId)
            && ($ownerCode = $options->ownerCode)
            && !empty($offerItems)
        ) {
            $coreRequest->setOffer(
                new Offer(
                    $offerId,
                    $ownerCode,
                    $offerItems,
                ),
            );
        } else {
            throw new \InvalidArgumentException('Invalid combination of arguments at TravelServiceListOptions');
        }

        $this->Request = new ServiceList\Request($coreRequest);

        if (!empty($options->paxs)) {
            $this->Request->setPaxs(
                new Paxs(
                    array_map(
                        static function (RequestPax $pax) {
                            return new Pax($pax);
                        },
                        $options->paxs,
                    ),
                ),
            );
        }

        if ($shoppingResponseId = $options->shoppingResponseId) {
            $this->Request->setShoppingResponse(new ShoppingResponse($shoppingResponseId));
        }
    }

    /**
     * @param TravelServiceListOptions $options
     * @return OfferItem[]
     */
    protected function createOfferItems(TravelServiceListOptions $options)
    {
        $offerItems = [];
        $rawOfferItems = $options->offerItems ?? $options->offerItem;

        if (!empty($rawOfferItems)) {
            if (!is_array($rawOfferItems)) {
                $rawOfferItems = [$rawOfferItems];
            }
            foreach ($rawOfferItems as $item) {
                if ($item instanceof OfferItem) {
                    $offerItems[] = $item;
                } elseif ($item instanceof RequestOfferItem) {
                    $services = $this->createServices($item->services ?? $item->serviceIds ?? $item->serviceId ?? $options->serviceId);
                    $offerItems[] = new OfferItem(
                        $item->offerItemId,
                        $item->ownerCode,
                        $services,
                    );
                } elseif (is_array($item)) {
                    $services = $this->createServices(
                        $item['services'] ?? $item['serviceIds'] ?? $item['serviceId'] ?? $item['serviceID'] ?? $options->serviceId ?? null,
                    );
                    $offerItems[] = new OfferItem(
                        $item['offerItemId'] ?? $item['offerItemID'] ?? null,
                        $item['ownerCode'] ?? null,
                        $services,
                    );
                } elseif (is_string($item)) {
                    $services = $this->createServices($options->serviceId ?? null);
                    $offerItems[] = new OfferItem(
                        $item,
                        null,
                        $services,
                    );
                }
            }
        } elseif (!empty($options->offerItemId)) {
            $services = $this->createServices($options->serviceIds ?? $options->serviceId ?? null);
            $offerItems[] = new OfferItem(
                $options->offerItemId,
                $options->ownerCode,
                $services,
            );
        }

        return $offerItems;
    }

    /**
     * @param mixed $servicesInput
     * @return Service[]
     */
    protected function createServices($servicesInput)
    {
        if ($servicesInput === null || $servicesInput === '') {
            return [];
        }

        if (!is_array($servicesInput)) {
            $servicesInput = [$servicesInput];
        }

        $services = [];
        foreach ($servicesInput as $service) {
            if ($service instanceof Service) {
                $services[] = $service;
            } elseif ($service instanceof RequestService) {
                $services[] = new Service($service->serviceId);
            } elseif (is_array($service)) {
                $serviceId = $service['serviceId'] ?? $service['serviceID'] ?? null;
                if ($serviceId !== null) {
                    $services[] = new Service($serviceId);
                }
            } elseif (is_scalar($service)) {
                $services[] = new Service($service);
            }
        }

        return $services;
    }
}
