<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Coaster;
use App\Entity\Park;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Validator\Constraints\Image;

class CoasterType extends AbstractType
{
    public function __construct(
        private AuthorizationCheckerInterface $authorizationChecker,
    ) {}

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
            // EntityType::class = 'Symfony\Bridge\Doctrine\Form\Type\EntityType'
            ->add('park', EntityType::class, [
                'class' => Park::class,
                'required' => false,
                'group_by' => 'country',
            ])
            ->add('categories', EntityType::class, [
                'class' => Category::class,
                'multiple' => true,
                // 'choice_label' => 'name',
                'expanded' => true, // Cases à cocher
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('c')
                        ->orderBy('c.name', 'ASC');
                }
            ])
            ->add('image', FileType::class, options :[
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image(maxSize:'6M')
                ]
            ])
        ;

        if ($this->authorizationChecker->isGranted('ROLE_ADMIN')) {
            $builder->add('published', options: [
                'label' => 'Publier la fiche',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Coaster::class, // 'App\Entity\Coaster'
        ]);
    }
}
