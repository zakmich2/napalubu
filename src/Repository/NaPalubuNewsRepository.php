<?php

namespace App\Repository;

use App\Entity\NaPalubuNews;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuNews>
 *
 * @method NaPalubuNews|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuNews|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuNews[]    findAll()
 * @method NaPalubuNews[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuNewsRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, NaPalubuNews::class);
    }

    public function add(NaPalubuNews $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuNews $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuNews[] Returns an array of NaPalubuNews objects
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
//    public function findOneBySomeField($value): ?NaPalubuNews
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    /**
     * @return NaPalubuNews[] Returns an array of NaPalubuNews objects
     */
    public function getLastNews($maxLimit = 5): array {
        return $this->createQueryBuilder('n')
                        ->orderBy('n.DateCreation', 'DESC')
                        ->setMaxResults($maxLimit)
                        ->getQuery()
                        ->getResult()
        ;
    }

    public function getNextNews($newsId): array {
        $news = $this->find($newsId);
        return $this->createQueryBuilder('n')
                        ->where('n.DateCreation > :val')
                        ->setParameter('val', $news->getDateCreation())
                        ->orderBy('n.DateCreation', 'DESC')
                        ->setMaxResults(5)
                        ->getQuery()
                        ->getResult()
        ;
    }

}
