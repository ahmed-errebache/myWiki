<?php

namespace App\Form;

use App\Entity\Coaster;
use App\Entity\Park;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CoasterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', options: [
                'label' => 'Nom du coaster'
            ])
            ->add('maxSpeed', options: [
                'label' => 'Vitesse max. (km/h)'
            ])
            ->add('length')
            ->add('maxHeight')
            ->add('operating', ChoiceType::class, options: [
                'label' => 'En fonctionnement',
                'choices' => [ // Liste de choix
                    'Oui' => true,
                    'Non' => false,
                ],
                'expanded' => true, // Affiche sous forme de boutons radio
            ])
            ->add('park', EntityType::class, [
                'class' => Park::class,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Coaster::class, // 'App\Entity\Coaster'
        ]);
    }
}
