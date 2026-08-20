<?php

namespace App\Repository;

use App\Entity\EmailNewsReceiver;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmailNewsReceiver>
 *
 * @method EmailNewsReceiver|null find($id, $lockMode = null, $lockVersion = null)
 * @method EmailNewsReceiver|null findOneBy(array $criteria, array $orderBy = null)
 * @method EmailNewsReceiver[]    findAll()
 * @method EmailNewsReceiver[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EmailNewsReceiverRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmailNewsReceiver::class);
    }

    public function add(EmailNewsReceiver $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(EmailNewsReceiver $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return EmailNewsReceiver[] Returns an array of EmailNewsReceiver objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?EmailNewsReceiver
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
