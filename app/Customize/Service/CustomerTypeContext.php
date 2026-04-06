<?php

declare(strict_types=1);

namespace Customize\Service;

use Customize\Common\CustomerType;
use Eccube\Entity\Customer;
use Symfony\Component\HttpFoundation\RequestStack;

class CustomerTypeContext
{
    public const SESSION_KEY = 'eccube.front.customer_type';

    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    public function getCurrentType(?Customer $customer = null): string
    {
        if ($customer && method_exists($customer, 'getCustomerType')) {
            $type = $customer->getCustomerType();
            $this->setSessionType($type);

            return $type;
        }

        $sessionType = $this->getSessionType();

        return CustomerType::isValid($sessionType) ? $sessionType : CustomerType::INDIVIDUAL;
    }

    public function isSme(?Customer $customer = null): bool
    {
        return $this->getCurrentType($customer) === CustomerType::SME;
    }

    public function setType(string $customerType, ?Customer $customer = null): void
    {
        $resolvedType = CustomerType::isValid($customerType) ? $customerType : CustomerType::INDIVIDUAL;

        if ($customer && method_exists($customer, 'setCustomerType')) {
            $customer->setCustomerType($resolvedType);
        }

        $this->setSessionType($resolvedType);
    }

    public function getSessionType(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return null;
        }

        $session = $request->getSession();
        if (!$session) {
            return null;
        }

        $value = $session->get(self::SESSION_KEY);

        return is_string($value) ? $value : null;
    }

    private function setSessionType(string $customerType): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        if (!$session) {
            return;
        }

        $session->set(self::SESSION_KEY, $customerType);
    }
}

