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

    public function findRecommendation(): array
    {
        // Étape 1 : Trouver les 3 villes avec le plus de logements
        $topCities = $this->createQueryBuilder('h_count')
            ->select('h_count.city, COUNT(h_count.id) as c_count')
            ->groupBy('h_count.city')
            ->orderBy('c_count', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getScalarResult();

        // On extrait juste les noms des villes (ex: ['Paris', 'Lyon', 'Marseille'])
        $targetCities = array_column($topCities, 'city');

        // Sécurité : si aucune ville n'est trouvée, on retourne un tableau vide
        if (empty($targetCities)) {
            return [];
        }

        $results = [];

        // Étape 2 : Récupérer les logements pour ces villes spécifiques
        $allResults = $this->createQueryBuilder('h')
            ->where('h.city IN (:cities)')
            ->setParameter('cities', $targetCities)
            ->leftJoin('h.reservations', 'r')
            ->addSelect('r')
            ->leftJoin('r.reviews', 'rv')
            ->addSelect('rv')
            ->getQuery()
            ->getResult();

        // Étape 3 : Structurer le retour (identique à votre fonction originale)
        foreach ($allResults as $housing) {
            $city = $housing->getCity();

            // On garde la limite de 15 logements par ville pour l'affichage
            if (!isset($results[$city]) || count($results[$city]) < 15) {
                $results[$city][] = $housing;
            }
        }

        return $results;
    }

    public function findHousingWithDetails(int $id): ?Housing
    {
        return $this->createQueryBuilder('h')
            ->leftJoin('h.owner', 'u')
            ->addSelect('u')
            ->leftJoin('h.photos', 'p')
            ->addSelect('p')
            ->leftJoin('h.reservations', 'rs')
            ->addSelect('rs')
            ->leftJoin('rs.reviews', 'rev')
            ->addSelect('rev')
            ->where('h.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function search(
        ?string $search,
        ?string $sort,
        ?string $minPrice,
        ?string $maxPrice,
        string $order = 'ASC',
    ): array {
        $minPrice = intval($minPrice);
        $maxPrice = intval($maxPrice);
        $qb = $this->createQueryBuilder('h')
            ->leftJoin('h.photos', 'p')
            ->addSelect('p')
            ->leftJoin('h.reservations', 'r')
            ->addSelect('r')
            ->leftJoin('r.reviews', 'rv')
            ->addSelect('rv');

        if (!empty($search)) {
            $qb->where('h.type LIKE :search')
                ->orWhere('h.city like :search')
                ->setParameter('search', "%$search%");
        }

        if ($minPrice && $maxPrice) {
            $qb->orWhere('h.price between :minPrice and :maxPrice')
                ->setParameter('minPrice', $minPrice)
                ->setParameter('maxPrice', $maxPrice);
        }
        $order = 'DESC' === strtoupper($order) ? 'DESC' : 'ASC';
        $sorts = ['price', 'nbPlace'];
        $sort = in_array($sort, $sorts, true) ? $sort : null;

        if ('price' === $sort) {
            $qb->orderBy('h.price', $order);
        } elseif ('nbPlace' === $sort) {
            $qb->orderBy('h.nbBedrooms', $order);
        } else {
            $qb->orderBy('h.city', $order);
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
