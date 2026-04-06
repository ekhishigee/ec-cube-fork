<?php

declare(strict_types=1);

namespace Customize\Twig;

use Customize\Common\CustomerType;
use Customize\Service\CustomerTypeContext;
use Customize\Service\CustomerTypeDisplayPolicy;
use Eccube\Entity\Customer;
use Eccube\Service\TaxRuleService;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class CustomerTypeExtension extends AbstractExtension
{
    public function __construct(
        private readonly CustomerTypeContext $customerTypeContext,
        private readonly CustomerTypeDisplayPolicy $customerTypeDisplayPolicy,
        private readonly TaxRuleService $taxRuleService,
        private readonly Security $security,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('current_customer_type', [$this, 'getCurrentCustomerType']),
            new TwigFunction('is_sme_customer_type', [$this, 'isSmeCustomerType']),
            new TwigFunction('customer_type_choices', [$this, 'getCustomerTypeChoices']),
            new TwigFunction('use_tax_included_price', [$this, 'useTaxIncludedPrice']),
            new TwigFunction('display_customer_type_price', [$this, 'displayCustomerTypePrice']),
            new TwigFunction('display_customer_type_price_with_tax_rule', [$this, 'displayCustomerTypePriceWithTaxRule']),
            new TwigFunction('customer_type_tax_label_key', [$this, 'getCustomerTypeTaxLabelKey']),
        ];
    }

    public function getCurrentCustomerType(): string
    {
        $Customer = $this->security->getUser();

        return $this->customerTypeContext->getCurrentType($Customer instanceof Customer ? $Customer : null);
    }

    public function isSmeCustomerType(): bool
    {
        return $this->getCurrentCustomerType() === CustomerType::SME;
    }

    public function useTaxIncludedPrice(): bool
    {
        $Customer = $this->security->getUser();

        return $this->customerTypeDisplayPolicy->useTaxIncludedPrice($Customer instanceof Customer ? $Customer : null);
    }

    /**
     * @param string|int|float|null $price
     * @param string|int|float|null $priceIncTax
     *
     * @return string|int|float|null
     */
    public function displayCustomerTypePrice($price, $priceIncTax)
    {
        return $this->useTaxIncludedPrice() ? $priceIncTax : $price;
    }

    public function getCustomerTypeTaxLabelKey(): string
    {
        return $this->useTaxIncludedPrice() ? 'common.tax_include' : 'common.tax_exclude';
    }

    /**
     * @param string|int|float|null $price
     * @param mixed $product
     * @param mixed $productClass
     *
     * @return string|int|float|null
     */
    public function displayCustomerTypePriceWithTaxRule($price, $product = null, $productClass = null)
    {
        if (!$this->useTaxIncludedPrice()) {
            return $price;
        }

        if ($price === null || $price === '') {
            return $price;
        }

        return $this->taxRuleService->getPriceIncTax((string) $price, $product, $productClass);
    }

    /**
     * @return array<string, string>
     */
    public function getCustomerTypeChoices(): array
    {
        return [
            'Individual (B2C)' => CustomerType::INDIVIDUAL,
            'Business (SME/B2B)' => CustomerType::SME,
        ];
    }
}

