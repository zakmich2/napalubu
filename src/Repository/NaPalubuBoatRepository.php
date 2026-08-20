<?php

namespace App\Repository;

use App\Entity\NaPalubuBoat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuBoat>
 *
 * @method NaPalubuBoat|null 0find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuBoat|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuBoat[]    findAll()
 * @method NaPalubuBoat[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuBoatRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, NaPalubuBoat::class);
    }

    public function add(NaPalubuBoat $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuBoat $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuBoat[] Returns an array of NaPalubuBoat objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('n.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }
//    public function findOneBySomeField($value): ?NaPalubuBoat
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function find3SimilarBoats(NaPalubuBoat $boat): array {
        return $this->createQueryBuilder('b')
                        ->leftJoin('b.PrizeList', 'p')
                        ->andWhere('b.LicenceTypeId = :val')
                        ->setParameter('val', $boat->getLicenceTypeId())
                        ->orderBy('p.MainSeasonWeekPrize', 'DESC')
                        ->setMaxResults(3)
                        ->getQuery()
                        ->getResult()
        ;
    }

    public function getNextBoatOrderNum(): int {
        // Vytvoří dotaz pro nalezení maximální hodnoty ve sloupci 'orderNum'
        $queryBuilder = $this->createQueryBuilder('b')
                ->select('MAX(b.orderNum) AS maxOrderNum');

        // Spustí dotaz a získá výsledek
        $result = $queryBuilder->getQuery()->getSingleScalarResult();

        // Pokud je výsledek null (žádné záznamy), začneme od 1.
        // Jinak k nalezené maximální hodnotě přičteme 1.
        return $result ? (int) $result + 1 : 1;
    }

}
