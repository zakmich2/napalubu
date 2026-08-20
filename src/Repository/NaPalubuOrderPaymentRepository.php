<?php

namespace App\Repository;

use App\Entity\NaPalubuOrderPayment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuOrderPayment>
 *
 * @method NaPalubuOrderPayment|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuOrderPayment|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuOrderPayment[]    findAll()
 * @method NaPalubuOrderPayment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuOrderPaymentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuOrderPayment::class);
    }

    public function add(NaPalubuOrderPayment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuOrderPayment $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuOrderPayment[] Returns an array of NaPalubuOrderPayment objects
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

//    public function findOneBySomeField($value): ?NaPalubuOrderPayment
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
