<?php

namespace App\Repository;

use App\Entity\User;
use App\Enum\UserStatut;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function findPaginated(int $limit, int $offset, array $filters = []): array
    {
        $qb = $this->createQueryBuilder('u')
            ->orderBy('u.id', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        $this->applyFilter($qb, $filters);

        return $qb->getQuery()->getResult();
    }

    public function countPaginated(array $filters = []): int
    {
        $qb = $this->createQueryBuilder('u')
            ->select('COUNT(u.id)');

        $this->applyFilter($qb, $filters);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function applyFilter(QueryBuilder $qb, array $filters = [])
    {
        if (!empty($filters['query'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    'LOWER(u.nom) LIKE :query',
                    'LOWER(u.prenom) LIKE :query',
                    'LOWER(u.username) LIKE :query',
                    'LOWER(u.email) LIKE :query',
                    'LOWER(u.telephone) LIKE :query',
                )
            )->setParameter('query', '%' . strtolower($filters['query']) . '%');
        }

        if (!empty($filters['statut'])) {
            $qb->andWhere('u.statut = :statut')
                ->setParameter('statut', $filters['statut']);
        }
    }

    /**
     * Summary of findByStatut
     * @param UserStatut $statut
     * @return array
     */
    public function findByStatut(UserStatut $statut): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    //    public function findOneBySomeField($value): ?User
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
