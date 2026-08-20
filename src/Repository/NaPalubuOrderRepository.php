<?php

namespace App\Repository;

use App\Entity\NaPalubuOrder;
use App\Entity\NaPalubuBoat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query\Expr\Join;

/**
 * @extends ServiceEntityRepository<NaPalubuOrder>
 *
 * @method NaPalubuOrder|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuOrder|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuOrder[]    findAll()
 * @method NaPalubuOrder[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuOrderRepository extends ServiceEntityRepository {

    public const ELEVATOR_DAYS_BEFORE = 11;

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, NaPalubuOrder::class);
    }

    public function add(NaPalubuOrder $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuOrder $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function GetOnOperator($operatorId): array {
        /* return $this->createQueryBuilder('o')
          ->andWhere('b.operator = :operatorId')
          ->setParameter('operatorId', $operatorId)
          ->leftJoin('NaPalubuOrder.boat', 'b')
          //            ->orderBy('n.id', 'ASC')
          ->setMaxResults(10)
          ->getQuery()
          ->getResult()
          ; */
        $dql = "SELECT o FROM App\Entity\NaPalubuOrder o 
        JOIN o.boat b 
        JOIN b.operator op 
        WHERE op.id = :operatorId ORDER BY o.dateCreated DESC";

        $entityManager = $this->getEntityManager();
        $query = $entityManager->createQuery($dql);
        $query->setParameter('operatorId', $operatorId);

        return $query->getResult();
    }

    public function GetOnCustomer($customerId): array {
        return $this->createQueryBuilder('o')
                        ->leftJoin('o.relation', 'u')
                        ->where('u.id = :customerID')
                        ->setParameter('customerID', $customerId)
                        ->orderBy('o.dateCreated', 'DESC')
                        ->getQuery()
                        ->getResult();
    }

    public function getLastOrderOfCurrentYear(): ?NaPalubuOrder {
        $startOfYear = new \DateTime('first day of January ' . date('Y'));
        $endOfYear = new \DateTime('last day of December ' . date('Y'));
        $endOfYear->setTime(23, 59, 59); // Nastaví konec roku přesně na 23:59:59
        return $this->createQueryBuilder('o')
                        ->where('o.dateCreated BETWEEN :start AND :end')
                        ->setParameter('start', $startOfYear)
                        ->setParameter('end', $endOfYear)
                        ->orderBy('o.dateCreated', 'DESC')
                        ->setMaxResults(1)
                        ->getQuery()
                        ->getOneOrNullResult();
    }

    public function findOrdersToCancel(): array {
        // Vypočítáme datum, od kterého budeme objednávky stornovat (před 3 dny)
        $threeDaysAgo = new \DateTime('-3 days');

        return $this->createQueryBuilder('o')
                        // Vybereme objednávky, které jsou aktivní
                        ->andWhere('o.state = :activeState')
                        ->setParameter('activeState', 'Aktivní') // Předpokládáme, že "active" je stav pro aktivní objednávky
                        // A nemají žádné přiřazené platby
                        ->leftJoin('o.payments', 'p')
                        ->andWhere('p.id IS NULL')

                        // A jsou starší než 3 dny
                        ->andWhere('o.dateCreated < :threeDaysAgo')
                        ->setParameter('threeDaysAgo', $threeDaysAgo)
                        ->getQuery()
                        ->getResult();
    }

    public function findOrdersStartsBy27Days(): array {
        $targetDate = new \DateTimeImmutable('+27 days');
        $startOfDay = $targetDate->setTime(0, 0, 0);
        $endOfDay = $targetDate->setTime(23, 59, 59);

        return $this->createQueryBuilder('o')
                        ->leftJoin('o.term', 't')
                        ->andWhere('o.state = :activeState')
                        ->andWhere('t.dateFrom BETWEEN :start AND :end')
                        ->setParameter('activeState', \App\Service\OrderService::ORDER_STATE_ACTIVE)
                        ->setParameter('start', $startOfDay)
                        ->setParameter('end', $endOfDay)
                        ->getQuery()
                        ->getResult();
    }

    /**
     * Najde aktivní objednávky, které začínají v rozmezí ode dneška do 27. dne (včetně).
     * * @return NaPalubuOrder[]
     */
    public function findOrdersStartsNowAnd27Days(): array {
        // Dnešek 00:00:00
        $startOfDay = (new \DateTimeImmutable('now'))->setTime(0, 0, 0);

        // Cílový den (dnešek + 26 dní) 23:59:59
        // Pokud chceš celkem 27 dní včetně dneška, +26 dní je správně.
        $endOfDay = (new \DateTimeImmutable('+26 days'))->setTime(23, 59, 59);

        return $this->createQueryBuilder('o')
                        ->leftJoin('o.term', 't')
                        ->andWhere('o.state = :activeState')
                        ->andWhere('t.dateFrom BETWEEN :start AND :end')
                        ->setParameter('activeState', \App\Service\OrderService::ORDER_STATE_ACTIVE)
                        ->setParameter('start', $startOfDay)
                        ->setParameter('end', $endOfDay)
                        ->getQuery()
                        ->getResult();
    }

    public function findOrdersForElevatorInfoEmail(): array {
        $daysBefore = self::ELEVATOR_DAYS_BEFORE;
        $startOfDay = (new \DateTimeImmutable('+' . $daysBefore . ' days'))->setTime(0, 0, 0);

        // Cílový den (dnešek + 26 dní) 23:59:59
        // Pokud chceš celkem 27 dní včetně dneška, +26 dní je správně.
        $endOfDay = (new \DateTimeImmutable('+' . $daysBefore . ' days'))->setTime(23, 59, 59);

        return $this->createQueryBuilder('o')
                        ->leftJoin('o.term', 't')
                        ->andWhere('o.state = :activeState')
                        ->andWhere('t.dateFrom BETWEEN :start AND :end')
                        ->setParameter('activeState', \App\Service\OrderService::ORDER_STATE_ACTIVE)
                        ->setParameter('start', $startOfDay)
                        ->setParameter('end', $endOfDay)
                        ->getQuery()
                        ->getResult();
    }

    public function findOrdersStartsNextWeek($returnSearchingWeekDates = false): array {
        $today = new \DateTime();

        // Pondělí příštího týdne
        $start = (clone $today)->modify('next monday')->setTime(0, 0, 0);

        // Neděle příštího týdne (klonujeme $start, abychom ho nezměnili)
        $end = (clone $start)->modify('+6 days')->setTime(23, 59, 59);

        if ($returnSearchingWeekDates) {
            return [$start, $end];
        }

        return $this->GetOrdersStartsBetweenDates($start, $end);
    }

    public function GetOrdersStartsBetweenDates(\DateTime $from, \DateTime $to): array {
        return $this->createQueryBuilder('o')
                        ->leftJoin('o.term', 't')
                        ->andWhere('o.state = :activeState')
                        ->andWhere('t.dateFrom BETWEEN :start AND :end')
                        ->setParameter('activeState', \App\Service\OrderService::ORDER_STATE_ACTIVE)
                        ->setParameter('start', $from)
                        ->setParameter('end', $to)
                        ->orderBy('t.dateFrom', 'ASC') // 🔥 seřazení
                        ->getQuery()
                        ->getResult();
    }

//    /**
//     * @return NaPalubuOrder[] Returns an array of NaPalubuOrder objects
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
//    public function findOneBySomeField($value): ?NaPalubuOrder
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
