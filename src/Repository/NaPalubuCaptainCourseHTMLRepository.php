<?php

namespace App\Repository;

use App\Entity\NaPalubuCaptainCourseHTML;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuCaptainCourseHTML>
 *
 * @method NaPalubuCaptainCourseHTML|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuCaptainCourseHTML|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuCaptainCourseHTML[]    findAll()
 * @method NaPalubuCaptainCourseHTML[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuCaptainCourseHTMLRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuCaptainCourseHTML::class);
    }

    public function add(NaPalubuCaptainCourseHTML $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuCaptainCourseHTML $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuCaptainCourseHTML[] Returns an array of NaPalubuCaptainCourseHTML objects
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

//    public function findOneBySomeField($value): ?NaPalubuCaptainCourseHTML
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
