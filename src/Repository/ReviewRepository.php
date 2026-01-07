<?php

namespace App\Repository;

use App\Entity\Housing;
use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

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
