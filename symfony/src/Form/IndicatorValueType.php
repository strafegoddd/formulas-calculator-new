<?php

namespace App\Form;

use App\Entity\Entity;
use App\Entity\Indicator;
use App\Entity\IndicatorValue;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class IndicatorValueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('value', NumberType::class)
            ->add('time', DateTimeType::class, [
                'widget' => 'single_text'
            ])
            ->add('indicator', EntityType::class, [
                'class' => Indicator::class,
                'choice_label' => 'id',
            ])
            ->add('entity', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => IndicatorValue::class,
        ]);
    }
}
