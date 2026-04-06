<?php

declare(strict_types=1);

namespace Customize\Form\Extension\Admin;

use Customize\Common\CustomerType;
use Eccube\Form\Type\Admin\CustomerType as AdminCustomerType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\NotBlank;

class CustomerTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [AdminCustomerType::class];
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('customer_type', ChoiceType::class, [
            'label' => 'Customer Type',
            'choices' => [
                'Individual (B2C)' => CustomerType::INDIVIDUAL,
                'Business (SME/B2B)' => CustomerType::SME,
            ],
            'required' => true,
            'expanded' => false,
            'multiple' => false,
            'constraints' => [
                new NotBlank(),
                new Choice(['choices' => CustomerType::values()]),
            ],
            'eccube_form_options' => [
                'auto_render' => true,
                'form_theme' => null,
                'style_class' => 'ec-select',
            ],
        ]);
    }
}

