<?php

namespace App\Repository;

use App\Entity\NaPalubuSentEmail;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuSentEmail>
 *
 * @method NaPalubuSentEmail|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuSentEmail|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuSentEmail[]    findAll()
 * @method NaPalubuSentEmail[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuSentEmailRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuSentEmail::class);
    }

    public function add(NaPalubuSentEmail $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuSentEmail $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuSentEmail[] Returns an array of NaPalubuSentEmail objects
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

//    public function findOneBySomeField($value): ?NaPalubuSentEmail
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
