<?php

namespace App\Repository;

use App\Entity\NaPalubuTempUserDiscount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuTempUserDiscount>
 *
 * @method NaPalubuTempUserDiscount|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuTempUserDiscount|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuTempUserDiscount[]    findAll()
 * @method NaPalubuTempUserDiscount[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuTempUserDiscountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuTempUserDiscount::class);
    }

    public function add(NaPalubuTempUserDiscount $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuTempUserDiscount $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuTempUserDiscount[] Returns an array of NaPalubuTempUserDiscount objects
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

//    public function findOneBySomeField($value): ?NaPalubuTempUserDiscount
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
