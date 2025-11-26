<?php

namespace App\Form;

use App\Entity\Park;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParkType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $years = range(date("Y"), 1950);

        $builder
            ->add('name')
            ->add('country', CountryType::class, [
                'preferred_choices' => ['FR', 'BE', 'DE', 'ES', 'LU'],
            ])
            ->add('openingYear', ChoiceType::class, options: [
                'choices' => array_combine($years, $years),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Park::class,
        ]);
    }
}
