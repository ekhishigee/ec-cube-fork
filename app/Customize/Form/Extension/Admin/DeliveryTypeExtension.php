<?php

declare(strict_types=1);

namespace Customize\Form\Extension\Admin;

use Eccube\Form\Type\Admin\DeliveryType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotNull;

class DeliveryTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [DeliveryType::class];
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('sme_available', ChoiceType::class, [
            'label' => 'Available for SME customer',
            'choices' => [
                'Available' => true,
                'Hidden' => false,
            ],
            'required' => true,
            'expanded' => false,
            'multiple' => false,
            'constraints' => [
                new NotNull(),
            ],
            'eccube_form_options' => [
                'auto_render' => true,
                'form_theme' => null,
                'style_class' => 'ec-select',
            ],
        ]);
    }
}

