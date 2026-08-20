<?php

namespace App\Repository;

use App\Entity\NaPalubuPriceList;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuPriceList>
 *
 * @method NaPalubuPriceList|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuPriceList|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuPriceList[]    findAll()
 * @method NaPalubuPriceList[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuPriceListRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuPriceList::class);
    }

    public function add(NaPalubuPriceList $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuPriceList $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuPriceList[] Returns an array of NaPalubuPriceList objects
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

//    public function findOneBySomeField($value): ?NaPalubuPriceList
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
