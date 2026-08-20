<?php

namespace App\Repository;

use App\Entity\NaPalubuDynamicHtmlContent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuDynamicHtmlContent>
 *
 * @method NaPalubuDynamicHtmlContent|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuDynamicHtmlContent|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuDynamicHtmlContent[]    findAll()
 * @method NaPalubuDynamicHtmlContent[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuDynamicHtmlContentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuDynamicHtmlContent::class);
    }

    public function add(NaPalubuDynamicHtmlContent $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuDynamicHtmlContent $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuDynamicHtmlContent[] Returns an array of NaPalubuDynamicHtmlContent objects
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

    public function findOneByName($value): ?NaPalubuDynamicHtmlContent
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.conName = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}
