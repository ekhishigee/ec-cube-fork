<?php

declare(strict_types=1);

namespace Customize\Service;

use Eccube\Entity\Customer;

class CustomerTypeDisplayPolicy
{
    public function __construct(private readonly CustomerTypeContext $customerTypeContext)
    {
    }

    public function useTaxIncludedPrice(?Customer $customer = null): bool
    {
        return $this->customerTypeContext->isSme($customer);
    }
}

