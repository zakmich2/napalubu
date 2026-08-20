<?php

namespace App\Repository;

use App\Entity\UserDiscount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserDiscount>
 *
 * @method UserDiscount|null find($id, $lockMode = null, $lockVersion = null)
 * @method UserDiscount|null findOneBy(array $criteria, array $orderBy = null)
 * @method UserDiscount[]    findAll()
 * @method UserDiscount[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserDiscountRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, UserDiscount::class);
    }

    public function add(UserDiscount $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(UserDiscount $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getByOrderCount(int $count): UserDiscount {
        if ($count >= 5) {
            return $this->find(4);
        } elseif ($count >= 3) {
            return $this->find(3);
        } elseif ($count >= 1) {
            return $this->find(2);
        } else {
            return $this->find(1);
        }
    }

//    /**
//     * @return UserDiscount[] Returns an array of UserDiscount objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }
//    public function findOneBySomeField($value): ?UserDiscount
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
