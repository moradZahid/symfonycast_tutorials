<?php

namespace App\Repository;

use App\Entity\StarshipPart;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Criteria;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use phpDocumentor\Reflection\Types\Collection;

/**
 * @extends ServiceEntityRepository<StarshipPart>
 */
class StarshipPartRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StarshipPart::class);
    }

    static public function createExpensiveCriteria(): Criteria
    {
        return $criteria = Criteria::create()
            ->andWhere(Criteria::expr()
                ->gt('price', 50000));
    }

    /**
     * @return Collection<int, StarshipPart>
     */
    public function getExpensiveParts(int $limit): Collection
    {

        return $this->createQueryBuilder('sp')
            ->addCriteria(self::createExpensiveCriteria())
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findAllWithPagination(): Pagerfanta
    {
        $query = $this->createQueryBuilder('s')
            ->getQuery();
        
        return new Pagerfanta(new QueryAdapter($query));
    }

    public function findAllOrderedByPrice(string $search = ''): Pagerfanta
    {
        $query = $this->createQueryBuilder('sp')
            ->orderBy('sp.price', 'DESC')
            ->innerJoin('sp.starship', 's')
            ->addSelect('s');
        $query = strlen($search) > 0
            ? $query->andWhere('LOWER(sp.name) LIKE :search OR LOWER(sp.notes) LIKE :search')
                ->setParameter('search', '%'.strtolower($search).'%')
            : $query;
        $query = $query->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    //    /**
    //     * @return StarshipPart[] Returns an array of StarshipPart objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?StarshipPart
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
