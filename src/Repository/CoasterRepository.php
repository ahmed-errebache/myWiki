<?php

namespace App\Repository;

use App\Entity\Coaster;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * @extends ServiceEntityRepository<Coaster>
 */
class CoasterRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private Security $security,
    )
    {
        parent::__construct($registry, Coaster::class);
    }

    public function findFiltered(
        int $parkId = 0,
        int $categoryId = 0,
        string $search = '',
        int $count = 30,
        int $page = 1,
    ): Paginator
    {
        $qb = $this->createQueryBuilder('c')
            ->addSelect('p, ca') // Doctrine va charger le parc et les catégories en même temps
            ->leftJoin('c.park', 'p')
            ->leftJoin('c.categories', 'ca')
        ;

        if ($parkId > 0) {
            $qb->andWhere('p.id = :parkId')
                ->setParameter('parkId', $parkId)
            ;
        }

        if ($categoryId > 0) {
            $qb->andWhere('ca.id = :catId')
                ->setParameter('catId', $categoryId)
            ;
        }

        if (strlen($search) > 2) {
            $qb->andWhere('c.name LIKE :search')
                ->setParameter('search', "%$search%")
            ;
        }

        $begin = ($page - 1) * $count; // Calcul de l'offset

        $qb->setMaxResults($count) // LIMIT
            ->setFirstResult($begin); // OFFSET

        $user = $this->security->getUser();

        // SUPER_ADMIN voit tout
        if ($this->security->isGranted('ROLE_SUPER_ADMIN')) {
            // Pas de filtre
        }
        // ADMIN voit seulement ses propres créations
        elseif ($this->security->isGranted('ROLE_ADMIN')) {
            $qb->andWhere('c.author = :author')
                ->setParameter('author', $user)
            ;
        }
        // USER voit les coasters publiés + ses propres créations
        else {
            $qb->andWhere('c.published = true OR (c.author = :author AND c.author IS NOT NULL)')
                ->setParameter('author', $user)
            ;
        }

        return new Paginator($qb->getQuery());
    }
}
