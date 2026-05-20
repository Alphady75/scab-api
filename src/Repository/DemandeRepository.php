<?php

namespace App\Repository;

use App\Entity\Demande;
use App\Entity\User;
use App\Enum\EngagementStatut;
use App\Service\UserService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Demande>
 */
class DemandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private UserService $userService)
    {
        parent::__construct($registry, Demande::class);
    }

    public function findPaginated(int $limit, int $offset, ?User $user = null): array
    {
        $qb = $this->createQueryBuilder('d')
            ->leftJoin('d.createdBy', 'u')->addSelect('u')
            ->leftJoin('d.validateurs', 'v')->addSelect('v')
            ->orderBy('d.id', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        if ($user) {
            $qb->andWhere(
                'd.createdBy = :user OR v.user = :user'
            )->setParameter('user', $user);
        }

        return $qb->getQuery()->getResult();
    }

    public function countDemandes(?User $user = null): int
    {
        $qb = $this->createQueryBuilder('d')
            ->select('COUNT(DISTINCT d.id)')
            ->leftJoin('d.createdBy', 'u')
            ->leftJoin('d.validateurs', 'v');

        $user = $user ?? $this->userService->getLogedInUser();

        if ($user) {
            $qb->andWhere(
                'd.createdBy = :user OR v.user = :user'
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
        $qb = $this->createQueryBuilder('d')
            ->leftJoin('d.createdBy', 'u')->addSelect('u')
            ->leftJoin('d.validateurs', 'v')->addSelect('v')
            ->andWhere('d.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('d.id', 'DESC');

        if ($user) {
            $qb->andWhere(
                'd.createdBy = :user OR v.user = :user'
            )->setParameter('user', $user);
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
//     * @return Demande[] Returns an array of Demande objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    //    public function findOneBySomeField($value): ?Demande
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
