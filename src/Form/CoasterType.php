<?php

namespace App\Form;

use App\Entity\Coaster;
use Symfony\Component\Form\AbstractType;
<<<<<<< HEAD
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
=======
>>>>>>> td2
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CoasterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
<<<<<<< HEAD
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
=======
            ->add('name')
            ->add('maxSpeed')
            ->add('length')
            ->add('maxHeight')
            ->add('operating')
>>>>>>> td2
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
<<<<<<< HEAD
            'data_class' => Coaster::class, // 'App\Entity\Coaster'
=======
            'data_class' => Coaster::class,
>>>>>>> td2
        ]);
    }
}
