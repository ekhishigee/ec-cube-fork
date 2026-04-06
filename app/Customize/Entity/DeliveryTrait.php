<?php

declare(strict_types=1);

namespace Customize\Entity;

use Doctrine\ORM\Mapping as ORM;
use Eccube\Annotation\EntityExtension;

/**
 * @EntityExtension("Eccube\Entity\Delivery")
 */
trait DeliveryTrait
{
    /**
     * @var bool
     *
     * @ORM\Column(name="sme_available", type="boolean", options={"default":true})
     */
    private $sme_available = true;

    public function setSmeAvailable(bool $smeAvailable): self
    {
        $this->sme_available = $smeAvailable;

        return $this;
    }

    public function isSmeAvailable(): bool
    {
        return (bool) $this->sme_available;
    }
}

