<?php

namespace App\Repository;

use App\Entity\Housing;
use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    public function findRandomReviews(): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.reservation', 'rs')
            ->join('rs.housing', 'h')
            ->join('rs.user', 'u')
            ->addSelect('rs', 'u', 'h')
            ->setMaxResults(15)
            ->where('r.rating > 3.5')
            ->getQuery()
            ->getResult();
    }

    public function findReviewsByHousing(Housing $housing): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.reservation', 'rs')
            ->join('rs.housing', 'h')
            ->join('rs.user', 'u')
            ->addSelect('rs', 'u', 'h')
            ->setMaxResults(15)
            ->where('rs.housing = :housing')
            ->setParameter('housing', $housing)
            ->getQuery()
            ->getResult();
    }

    public function findReviewsByUser(UserInterface $user): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.reservation', 'rs')
            ->join('rs.housing', 'h')
            ->join('rs.user', 'u')
            ->leftJoin('h.owner', 'ho')
            ->addSelect('rs', 'u', 'h','ho')
            ->setMaxResults(15)
            ->where('rs.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }

    public function hasUserReviewedHousing(UserInterface $user, Housing $housing): bool
    {
        $count = $this->createQueryBuilder('r')
        ->select('count(r.id)')
            ->join('r.reservation', 'rs')
            ->where('rs.user = :user')
            ->andWhere('rs.housing = :housing')
            ->setParameter('user', $user)
            ->setParameter('housing', $housing)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }

    //    /**
    //     * @return Review[] Returns an array of Review objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Review
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
