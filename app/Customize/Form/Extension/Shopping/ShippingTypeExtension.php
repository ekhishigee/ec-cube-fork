<?php

declare(strict_types=1);

namespace Customize\Form\Extension\Shopping;

use Customize\Service\SmeDeliveryFilterService;
use Eccube\Entity\Shipping;
use Eccube\Form\Type\Shopping\ShippingType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormBuilderInterface;

class ShippingTypeExtension extends AbstractTypeExtension
{
    public function __construct(
        private readonly SmeDeliveryFilterService $smeDeliveryFilterService,
        private readonly Security $security,
    ) {
    }

    public static function getExtendedTypes(): iterable
    {
        return [ShippingType::class];
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            $form = $event->getForm();
            $Shipping = $event->getData();
            if (!$Shipping instanceof Shipping || !$form->has('Delivery')) {
                return;
            }

            $deliveryForm = $form->get('Delivery');
            $config = $deliveryForm->getConfig();
            $fieldOptions = $config->getOptions();
            $choices = $fieldOptions['choices'] ?? [];
            if (!is_array($choices)) {
                return;
            }

            $Customer = $this->security->getUser();
            $filteredChoices = $this->smeDeliveryFilterService->filter($choices, $Customer);
            $fieldOptions['choices'] = $filteredChoices;

            $currentDelivery = $Shipping->getDelivery();
            if ($currentDelivery) {
                $allowedIds = array_map(static fn ($Delivery) => $Delivery->getId(), $filteredChoices);
                if (!in_array($currentDelivery->getId(), $allowedIds, true)) {
                    $Shipping->setDelivery(null);
                }
            }

            $form->add('Delivery', EntityType::class, $fieldOptions);
        }, -10);
    }
}

