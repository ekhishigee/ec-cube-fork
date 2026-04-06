<?php

declare(strict_types=1);

namespace Customize\Service;

use Eccube\Entity\Customer;
use Eccube\Entity\Delivery;

class SmeDeliveryFilterService
{
    public function __construct(private readonly CustomerTypeContext $customerTypeContext)
    {
    }

    /**
     * @param Delivery[] $deliveries
     *
     * @return Delivery[]
     */
    public function filter(array $deliveries, ?Customer $customer = null): array
    {
        if (!$this->customerTypeContext->isSme($customer)) {
            return $deliveries;
        }

        return array_values(array_filter($deliveries, function ($delivery) {
            if (!$delivery instanceof Delivery) {
                return false;
            }

            if (method_exists($delivery, 'isSmeAvailable')) {
                return $delivery->isSmeAvailable();
            }

            return true;
        }));
    }
}

