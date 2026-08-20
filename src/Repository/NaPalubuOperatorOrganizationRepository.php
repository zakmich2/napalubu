<?php

namespace App\Repository;

use App\Entity\NaPalubuOperatorOrganization;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuOperatorOrganization>
 *
 * @method NaPalubuOperatorOrganization|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuOperatorOrganization|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuOperatorOrganization[]    findAll()
 * @method NaPalubuOperatorOrganization[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuOperatorOrganizationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuOperatorOrganization::class);
    }

    public function add(NaPalubuOperatorOrganization $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuOperatorOrganization $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuOperatorOrganization[] Returns an array of NaPalubuOperatorOrganization objects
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

//    public function findOneBySomeField($value): ?NaPalubuOperatorOrganization
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
