<?php

namespace App\Repository;

use App\Entity\NaPalubuDobreVedetContent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuDobreVedetContent>
 *
 * @method NaPalubuDobreVedetContent|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuDobreVedetContent|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuDobreVedetContent[]    findAll()
 * @method NaPalubuDobreVedetContent[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuDobreVedetContentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NaPalubuDobreVedetContent::class);
    }

    public function add(NaPalubuDobreVedetContent $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuDobreVedetContent $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return NaPalubuDobreVedetContent[] Returns an array of NaPalubuDobreVedetContent objects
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

    public function findAllByType($value): ?array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.Type = :val')
            ->setParameter('val', $value)
            ->orderBy('n.OrderNum', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
