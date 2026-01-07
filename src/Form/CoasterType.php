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
                'label' => 'Nom du coaster',
            ])
            ->add('maxSpeed')
            ->add('length')
            ->add('maxHeight', options: [
                'help' => 'En métres',
            ])
            ->add('operating', ChoiceType::class, options: [
                'label' => 'En fonctionnement',
                'choices' => [ // Choix disponibles
                    'Oui' => true,
                    'Non' => false,
                ],
                'expanded' => true, // Affiche sous forme de boutons Radio
            ])
            ->add('park', EntityType::class, [
                'class' => Park::class,
                'required' => false,
                'placeholder' => 'Aucun parc',
                'help' => 'Parc dans lequel est le coaster',
                'group_by' => 'country', // Groupe les parcs par pays
            ])
            ->add('categories', EntityType::class, [
                'class' => Category::class,
                'multiple' => true,
                'expanded' => true, // Case à cocher
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    // Trie les catégories par ordre alpha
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
            'data_class' => Coaster::class,
        ]);
    }
}
