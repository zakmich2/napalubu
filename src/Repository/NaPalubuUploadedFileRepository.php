<?php

namespace App\Repository;

use App\Entity\NaPalubuUploadedFile;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuUploadedFile>
 *
 * @method NaPalubuUploadedFile|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuUploadedFile|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuUploadedFile[]    findAll()
 * @method NaPalubuUploadedFile[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuUploadedFileRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, NaPalubuUploadedFile::class);
    }

    public function add(NaPalubuUploadedFile $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuUploadedFile $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getBoatImages($boatId): array {
        $value = 'images/boats/' . $boatId . '/';
        $images = $this->createQueryBuilder('n')
                ->andWhere('n.filePath like :val')
                ->setParameter('val', $value . '%')
                ->orderBy('n.filePath')
                ->getQuery()
                ->getResult()
        ;
        return $images;
    }

//    /**
//     * @return NaPalubuUploadedFile[] Returns an array of NaPalubuUploadedFile objects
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
//    public function findOneBySomeField($value): ?NaPalubuUploadedFile
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
