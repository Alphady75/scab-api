<?php

namespace App\Repository;

use App\Entity\Engagement;
use App\Entity\User;
use App\Enum\EngagementStatut;
use App\Service\UserService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Engagement>
 */
class EngagementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private UserService $userService)
    {
        parent::__construct($registry, Engagement::class);
    }

    public function findPaginated(int $limit, int $offset, ?User $user = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.createdBy', 'u')->addSelect('u')
            ->leftJoin('e.validateurs', 'v')->addSelect('v')
            ->orderBy('e.id', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        if ($user) {
            $qb->andWhere(
                'e.createdBy = :user OR v.user = :user'
            )->setParameter('user', $user);
        }

        return $qb->getQuery()->getResult();
    }

    public function countEngagements(?User $user = null): int
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COUNT(DISTINCT e.id)')
            ->leftJoin('e.createdBy', 'u')
            ->leftJoin('e.validateurs', 'v');

        $user = $user ?? $this->userService->getLogedInUser();

        if ($user) {
            $qb->andWhere(
                'e.createdBy = :user OR v.user = :user'
            )->setParameter('user', $user);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Summary of findByStatut
     * @param EngagementStatut $statut
     * @return array
     */
    public function findByStatut(EngagementStatut $statut, User $user): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.createdBy', 'u')->addSelect('u')
            ->leftJoin('e.validateurs', 'v')->addSelect('v')
            ->andWhere('e.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('e.id', 'DESC');

        if ($user) {
            $qb->andWhere(
                'e.createdBy = :user OR v.user = :user'
            )->setParameter('user', $user);
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
//     * @return Engagement[] Returns an array of Engagement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    //    public function findOneBySomeField($value): ?Engagement
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
