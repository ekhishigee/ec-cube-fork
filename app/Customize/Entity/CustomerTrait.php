<?php

declare(strict_types=1);

namespace Customize\Entity;

use Customize\Common\CustomerType;
use Doctrine\ORM\Mapping as ORM;
use Eccube\Annotation\EntityExtension;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @EntityExtension("Eccube\Entity\Customer")
 */
trait CustomerTrait
{
    /**
     * @var string
     *
     * @ORM\Column(name="customer_type", type="string", length=20, options={"default":"individual"})
     * @Assert\Choice(callback={"Customize\Common\CustomerType", "values"})
     */
    private $customer_type = CustomerType::INDIVIDUAL;

    public function setCustomerType(string $customerType): self
    {
        if (!CustomerType::isValid($customerType)) {
            $customerType = CustomerType::INDIVIDUAL;
        }

        $this->customer_type = $customerType;

        return $this;
    }

    public function getCustomerType(): string
    {
        if (!CustomerType::isValid($this->customer_type ?? null)) {
            return CustomerType::INDIVIDUAL;
        }

        return $this->customer_type;
    }

    public function isSmeCustomerType(): bool
    {
        return $this->getCustomerType() === CustomerType::SME;
    }
}

