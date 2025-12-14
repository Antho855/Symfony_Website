<?php

namespace App\Repository;

use App\Entity\Housing;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Housing>
 */
class HousingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Housing::class);
    }

    public function findRecommendation(array $cities): array
    {
        $results = [];

        foreach ($cities as $city) {
            $cityResults = $this->createQueryBuilder('h')
                ->where('h.city = :city')
                ->setParameter('city', $city)
                ->orderBy('h.id', 'DESC')
                ->setMaxResults(15)
                ->getQuery()
                ->getResult();

            if (!empty($cityResults)) {
                $results[$city] = $cityResults;
            }
        }

        return $results;
    }

    public function search(?string $search,
                            ?string $sort,
                            string $order = 'ASC'): array
    {
        $qb = $this->createQueryBuilder('h')
            ->leftJoin('h.photos', 'p')
            ->addSelect('p');

        if (!empty($search)) {
            $qb->where('h.type LIKE :search')
                ->orWhere('h.city like :search')
                ->setParameter('search', "%$search%");
        }

        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        $sorts = ['price', 'nbPlace'];
        $sort = in_array($sort, $sorts, true) ? $sort : null;

        if ($sort === 'price') {
            $qb->orderBy('h.price', $order);

        } elseif ($sort === 'nbPlace') {
            $qb->orderBy('h.nbBedrooms', $order);

        } else {
            $qb->orderBy('h.city', 'ASC');
        }

        $query = $qb->getQuery();

        return $query->execute();
    }

    //    /**
    //     * @return Housing[] Returns an array of Housing objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('h')
    //            ->andWhere('h.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('h.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Housing
    //    {
    //        return $this->createQueryBuilder('h')
    //            ->andWhere('h.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
