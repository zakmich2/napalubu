<?php

namespace App\Repository;

use App\Entity\NaPalubuOrderTerm;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NaPalubuOrderTerm>
 *
 * @method NaPalubuOrderTerm|null find($id, $lockMode = null, $lockVersion = null)
 * @method NaPalubuOrderTerm|null findOneBy(array $criteria, array $orderBy = null)
 * @method NaPalubuOrderTerm[]    findAll()
 * @method NaPalubuOrderTerm[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NaPalubuOrderTermRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, NaPalubuOrderTerm::class);
    }

    public function add(NaPalubuOrderTerm $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(NaPalubuOrderTerm $entity, bool $flush = false): void {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return NaPalubuOrderTerm[] Returns an array of NaPalubuOrderTerm objects
     */
    public function findByBoatMonthAndLicenceType($boatId = false, $year = false, $month = false, $boatLicenceType = \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE, $freeTermsOnly = false): array {
        $firstDayOfMonth = new \DateTime("$year-$month-01");
        $lastDayOfMonth = (clone $firstDayOfMonth)->modify('last day of this month');
        return $this->findByBoatStartEndDayAndLicenceType($boatId, $firstDayOfMonth, $lastDayOfMonth, $boatLicenceType, $freeTermsOnly);
    }

    public function findByBoatStartEndDayAndLicenceType($boatId = false, \DateTime $startDate = NULL, \DateTime $endDate = NULL, $boatLicenceType = \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE, $freeTermsOnly = false, $returnOnlyOneBoatTerm = false): array {
        $qb = $this->createQueryBuilder('t')->leftJoin('t.boat', 'b')->leftJoin('t.naPalubuOrders', 'o');
        if ($boatId) {
            $qb->andWhere('t.boat = :boatId')->setParameter('boatId', $boatId);
        }
        $qb->andWhere('t.dateFrom BETWEEN :startDate AND :endDate OR t.dateTo BETWEEN :startDate AND :endDate');
        $qb->andWhere('t.dateFrom >= CURRENT_DATE()');
        if ($boatLicenceType) {
            $qb->andWhere('b.LicenceTypeId = :licenceTypeId')->setParameter('licenceTypeId', $boatLicenceType);
        }
        if ($freeTermsOnly) {
            $qb->andWhere('t.occupied = FALSE');
        }
        $qb->setParameter('startDate', $startDate)->setParameter('endDate', $endDate);
        $result = $qb->getQuery()->getResult();
        return $result;
    }

    public function findMostExpensiveFreeTermByMonthAndLicenceType($month, $licenceType = false, $boatId = false): ?NaPalubuOrderTerm {
        $year = date('Y');
        $startDate = new \DateTime("$year-$month-01");
        $endDate = (clone $startDate)->modify('last day of this month');
        $qb = $this->createQueryBuilder('t')->leftJoin('t.boat', 'b')->leftJoin('t.naPalubuOrders', 'o');
        $qb->andWhere('t.dateFrom BETWEEN :startDate AND :endDate OR t.dateTo BETWEEN :startDate AND :endDate')
                ->andWhere('o.id IS NULL');
        if ($licenceType) {
            $qb->andWhere('b.LicenceTypeId = :licenceTypeId');
            $qb->setParameter('licenceTypeId', $licenceType);
        }
        if ($boatId) {
            $qb->andWhere('b.id = :boatId');
            $qb->setParameter('boatId', $boatId);
        }
        $qb->setParameter('startDate', $startDate)->setParameter('endDate', $endDate);
        $qb->orderBy('t.prize', 'DESC');
        $result = $qb->getQuery()->getResult();
        if ($result) {
            return $result[0];
        }
        return NULL;
    }

    public function findFirstMonthWithFreeTerm($licenceType): ?\DateTime {
        $qb = $this->createQueryBuilder('t')
                ->leftJoin('t.boat', 'b')
                ->leftJoin('t.naPalubuOrders', 'o')
                ->andWhere('t.dateFrom > :now')
                ->andWhere('t.occupied = false')
                ->andWhere('b.LicenceTypeId = :licenceType')
                ->setParameter('now', new \DateTime())
                ->setParameter('licenceType', $licenceType)
                ->orderBy('t.dateFrom', 'ASC')
                ->setMaxResults(1);

        $result = $qb->getQuery()->getOneOrNullResult();

        return $result ? \DateTime::createFromFormat('Y-m', $result->getDateFrom()->format('Y-m')) : new \DateTime();
    }

    /**
     * Vyhleda terminy lode, ktere se prekryvaji s danym jinym terminem.
     * @param NaPalubuOrderTerm $term - termin, pro ktery se maji vyhledat terminy
     * @return array
     */
    public function getSameDateTerms(NaPalubuOrderTerm $term): array {
        $qb = $this->createQueryBuilder('t')->leftJoin('t.boat', 'b');
        $qb->andWhere('b.id = :boatId');
        $qb->setParameter('boatId', $term->getBoat()->getId());
        //$qb->andWhere('t.dateFrom > :startDate AND t.dateFrom < :endDate OR t.dateTo > :startDate AND t.dateTo < :endDate');
        $qb->andwhere(':startDate < t.dateTo')
                ->andWhere(':endDate > t.dateFrom')
                ->andWhere('t.dateTo != :startDate');
        $qb->setParameter('startDate', $term->getDateFrom())->setParameter('endDate', $term->getDateTo());
        return $qb->getQuery()->getResult();
    }

    public function getLastMinuteTermsByBoat($boat): array {
        $today = new \DateTimeImmutable();

        $firstMinute = NaPalubuOrderTerm::IsTodayFirstMinuteDate();
        if ($firstMinute) {
            return $this->createQueryBuilder('t') // 't' je alias pro vaši entitu (např. Term)
                            ->andWhere('t.boat = :boat')
                            ->andWhere('t.dateFrom >= :today') // Zde je podmínka "větší než nebo rovno dnešku"
                            ->setParameter('boat', $boat)
                            ->setParameter('today', $today)
                            ->orderBy('t.dateFrom', 'ASC') // Volitelné: seřadit podle data od
                            ->getQuery()
                            ->getResult();
        }
        // Pro porovnání "větší než dnešek" potřebujeme začátek dneška, aby se zahrnuly termíny začínající dnes
        $today->setTime(0, 0, 0); // Nastavíme čas na 00:00:00 pro začátek dne

        return $this->createQueryBuilder('t') // 't' je alias pro vaši entitu (např. Term)
                        ->andWhere('t.isLastMinute = :isLastMinute')
                        ->andWhere('t.boat = :boat')
                        ->andWhere('t.dateFrom >= :today') // Zde je podmínka "větší než nebo rovno dnešku"
                        ->setParameter('isLastMinute', true)
                        ->setParameter('boat', $boat)
                        ->setParameter('today', $today)
                        ->orderBy('t.dateFrom', 'ASC') // Volitelné: seřadit podle data od
                        ->getQuery()
                        ->getResult();
    }

    /**
     * Označuje termíny na základě aktuálního data.
     *
     * @return bool True, pokud byly nalezeny a případně označeny relevantní termíny, jinak False.
     */
    public function markFirstMinuteTerms(): bool {
        $currentDate = new \DateTime();
        $currentMonth = (int) $currentDate->format('m');
        $currentDay = (int) $currentDate->format('d');
        $currentYear = (int) $currentDate->format('Y');
        $nextYear = $currentYear + 1;

        $foundTerms = false; // Příznak, zda byly nalezeny nějaké termíny
        $percent = 0;
        $isFirstMinute = false;
        // Podmínka pro říjen (říjen je měsíc 10) a ještě není konec roku
        if ($currentMonth >= 10 && $currentDate->format('Y-m-d') <= ($currentYear + 1) . '-01-01') {
            // Hledáme termíny, které začínají příští rok
            $start = new \DateTime('1.1.' . $nextYear);
            $end = new \DateTime('31.12.' . $nextYear);
            $percent = 10;
            $isFirstMinute = true;

            $terms = $this->getFirstMinuteTermsBadDiscountSet($start, $end, $isFirstMinute, $percent);
        } else

        // Podmínka pro 1. leden až konec února (měsíce 1 a 2)
        // Používáme || pro "nebo", protože chceme zkontrolovat, zda je leden NEBO únor.
        // A zároveň kontrolujeme, že není březen (měsíc 3) nebo později.
        if (($currentMonth === 1 || $currentMonth === 2) && $currentDate->format('Y-m-d') < $currentYear . '-03-01') {
            // Hledáme letošní termíny (aktuální rok)
            $start = new \DateTime('1.1.' . $currentYear);
            $end = new \DateTime('31.12.' . $currentYear);
            $percent = 5;
            $isFirstMinute = true;

            $terms = $this->getFirstMinuteTermsBadDiscountSet($start, $end, $isFirstMinute, $percent);
        } else {
            $isFirstMinute = false;
            $start = new \DateTime('1.1.' . $currentYear);
            $end = new \DateTime('31.12.' . $currentYear);

            $terms = $this->getFirstMinuteTermsBadDiscountSet($start, $end, $isFirstMinute, false);
        }

        if ($terms) {
            foreach ($terms as $term) {
                $changed = false;
                if ($isFirstMinute != $term->getIsFirstMinute()) {
                    $term->setIsFirstMinute($isFirstMinute);
                    $changed = true;
                }
                if ($isFirstMinute && $percent != $term->getPercentDiscount()) {
                    $term->setPercentDiscount($percent);
                    $changed = true;
                }
                if ($changed) {
                    $this->getEntityManager()->persist($term);
                }
            }
            $this->getEntityManager()->flush();
            $foundTerms = true;
        }

        return $foundTerms;
    }

    public function getAllFreeTermsByStartEnd(\DateTime $start, \DateTime $end): array {
        $qb = $this->createQueryBuilder('t')
                ->andWhere('t.dateFrom >= :start')
                ->andWhere('t.dateFrom <= :end')
                ->andWhere('t.occupied = false')
                ->setParameter('start', $start)
                ->setParameter('end', $end);
        return $qb->getQuery()->getResult();
    }

    private function getFirstMinuteTermsBadDiscountSet(\DateTime $start, \DateTime $end, bool $isFirstMinute, $percentDiscount = false): array {
        $qb = $this->createQueryBuilder('t')
                ->andWhere('t.dateFrom >= :start')
                ->andWhere('t.dateFrom <= :end')
                ->andWhere('t.occupied = false')
                ->andWhere('t.isFirstMinute <> :firstMinute');

        if ($percentDiscount !== false) {
            $qb->andWhere('t.percentDiscount <> :percentDiscount')->setParameter('percentDiscount', $percentDiscount);
        }

        $qb->setParameter('start', $start)
                ->setParameter('end', $end)
                ->setParameter('firstMinute', $isFirstMinute);
        return $qb->getQuery()->getResult();
    }

    public function getFirstFreeTermFromNow(
            int $licenceId = \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE,
            $boat = false
    ): array {
        $start = new \DateTimeImmutable();
        $start = $start->format('Y-m-d');
        $qb = $this->createQueryBuilder('t')
                ->leftJoin('t.boat', 'b')
                ->andWhere('t.dateFrom >= :start')
                ->andWhere('t.occupied = false')
                ->andWhere('b.LicenceTypeId = :licenceTypeId');
        if ($boat){
            $qb->andWhere('t.boat = :boat')
                    ->setParameter('boat', $boat);
        }
        $qb->setParameter('licenceTypeId', $licenceId)
                ->setParameter('start', $start)
                ->orderBy('t.dateFrom', 'ASC');

        $terms = $qb->getQuery()->getResult();

        // Dodatečné řazení v PHP
        usort($terms, function ($a, $b) {
            /** @var \App\Entity\Term $a */
            /** @var \App\Entity\Term $b */
            // Nejprve porovnání podle začátku
            $cmp = $a->getDateFrom() <=> $b->getDateFrom();
            if ($cmp !== 0) {
                return $cmp;
            }

            // Pokud začátek stejný, řadit podle délky (kratší první)
            $lenA = $a->getDateTo()->getTimestamp() - $a->getDateFrom()->getTimestamp();
            $lenB = $b->getDateTo()->getTimestamp() - $b->getDateFrom()->getTimestamp();

            return $lenA <=> $lenB;
        });

        return $terms;
    }

//    public function findOneBySomeField($value): ?NaPalubuOrderTerm
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
