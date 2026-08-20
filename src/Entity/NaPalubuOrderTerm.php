<?php

namespace App\Entity;

use App\Repository\NaPalubuOrderTermRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuOrderTermRepository::class)
 */
class NaPalubuOrderTerm {

    const FIRST_MINUTE_FIRST = 1;
    const FIRST_MINUTE_SECOND = 2;
    const FIRST_MINUTE_NONE = 0;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="date")
     */
    private $dateFrom;

    /**
     * @ORM\Column(type="date")
     */
    private $dateTo;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $description;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOrder::class, mappedBy="term")
     */
    private $naPalubuOrders;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuBoat::class, inversedBy="naPalubuOrderTerms")
     */
    private $boat;

    /**
     * @ORM\Column(type="float")
     */
    private $prize;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isLastMinute;

    /**
     * @ORM\Column(type="boolean")
     */
    private $occupied;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $percentDiscount;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $isFirstMinute;

    public function __construct() {
        $this->naPalubuOrders = new ArrayCollection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getDateFrom(): ?\DateTimeInterface {
        return $this->dateFrom;
    }

    public function setDateFrom(\DateTimeInterface $dateFrom): self {
        $this->dateFrom = $dateFrom;

        return $this;
    }

    public function getDateTo(): ?\DateTimeInterface {
        return $this->dateTo;
    }

    public function setDateTo(\DateTimeInterface $dateTo): self {
        $this->dateTo = $dateTo;

        return $this;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function setDescription(?string $description): self {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuOrder>
     */
    public function getNaPalubuOrders(): Collection {
        return $this->naPalubuOrders;
    }

    public function addNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if (!$this->naPalubuOrders->contains($naPalubuOrder)) {
            $this->naPalubuOrders[] = $naPalubuOrder;
            $naPalubuOrder->setTerm($this);
        }

        return $this;
    }

    public function removeNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if ($this->naPalubuOrders->removeElement($naPalubuOrder)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuOrder->getTerm() === $this) {
                $naPalubuOrder->setTerm(null);
            }
        }

        return $this;
    }

    public function getBoat(): ?NaPalubuBoat {
        return $this->boat;
    }

    public function setBoat(?NaPalubuBoat $boat): self {
        $this->boat = $boat;

        return $this;
    }

    public function getPrize($includeLastMinuteDiscount = false): ?float {
        if ($includeLastMinuteDiscount) {
            return $this->prize * (1 - $this->getPercentDiscount() / 100);
        }
        return $this->prize;
    }

    public function setPrize(float $prize): self {
        $this->prize = $prize;

        return $this;
    }

    public function isIsLastMinute(): ?bool {
        return $this->isLastMinute;
    }

    public function setIsLastMinute(bool $isLastMinute): self {
        $this->isLastMinute = $isLastMinute;

        return $this;
    }

    /**
     * Check if the given date matches dateFrom
     *
     * @param \DateTime $date
     * @return bool
     */
    public function isStartDay(\DateTime $date): bool {
        return $this->dateFrom->format('Y-m-d') === $date->format('Y-m-d');
    }

    /**
     * Check if the given date matches dateTo
     *
     * @param \DateTime $date
     * @return bool
     */
    public function isEndDay(\DateTime $date): bool {
        return $this->dateTo->format('Y-m-d') === $date->format('Y-m-d');
    }

    /**
     * Check if the given date is between dateFrom and dateTo
     *
     * @param \DateTime $date
     * @return bool
     */
    public function isInTerm(\DateTime $date): bool {
        $result = $date >= $this->dateFrom && $date <= $this->dateTo;
        return $result;
    }

    public function isTermDate(\DateTime $date): bool {
        if ($this->isStartDay($date)) {
            return true;
        } else if ($this->isEndDay($date)) {
            return true;
        } else if ($this->isInTerm($date)) {
            return true;
        } else {
            return false;
        }
    }

    /* Vraci poradi dne konce terminu v ramci tydne. Napr. pokud konci termin v utery, tak vraci 2.
     */

    public function getEndDateStandingByWeek(): int {
        return $this->getDateTo()->format('N');
    }

    /* Vraci poradi dne zacatku terminu v ramci tydne. Napr. pokud zacina termin v utery, tak vraci 2.
     */

    public function getStartDateStandingByWeek(): int {
        return $this->getDateFrom()->format('N');
    }

    public function getTotalDays(): int {
        $interval = $this->getDateTo()->diff($this->getDateFrom());

        // Vrátí počet dní jako celé číslo
        $days = $interval->days;
        if ($days == 0) {
            return 1;
        }
        return $days;
    }

    /*
     * Vraci datum uprostred terminu.
     */

    public function getMiddleDate(): \DateTime {
        $time1 = $this->getDateFrom()->getTimestamp();
        $time2 = $this->getDateTo()->getTimestamp();

        $middleTime = ($time1 + $time2) / 2;

        return (new \DateTime())->setTimestamp($middleTime);
    }

    /*
     * Testuje, jestli dane datum je uprostred terminu.
     */

    public function isDateInTheMiddle(\DateTime $date): bool {
        return $this->getMiddleDate()->format('Y-m-d') === $date->format('Y-m-d');
    }

    public function isOccupied(): ?bool {
        return $this->occupied;
    }

    public function setOccupied(bool $occupied): self {
        $this->occupied = $occupied;

        return $this;
    }

    /**
     * Vrací pole, kde klíče představují jednotlivé dny v rozsahu od `getDateFrom` do `getDateTo`
     * (včetně), a hodnoty jsou pole obsahující aktuální instanci objektu.
     *
     * Každý den v časovém rozsahu bude mít svůj vlastní klíč ve formátu `d.m.Y`, 
     * který obsahuje tuto instanci třídy. Tato metoda je užitečná pro mapování objektu
     * k jednotlivým dnům v jeho časovém rozsahu.
     *
     * @return array Pole, kde klíče jsou data ve formátu `d.m.Y`, 
     *               a hodnoty jsou pole obsahující tuto instanci třídy.
     *
     * @throws \Exception Pokud `getDateFrom` nebo `getDateTo` vrací `null`, nebo pokud 
     *                    se s těmito daty vyskytne chyba při jejich manipulaci.
     */
    public function getSelfPerDateInArray(): array {
        $result = array();
        $currentDate = clone $this->getDateFrom(); // Klonujeme, abychom neovlivnili původní objekt
        while ($currentDate <= $this->getDateTo()) {
            // Tady můžete pracovat s $currentDate
            $result[$currentDate->format('d.m.Y')][] = $this->getId();
            // Posuneme se o 1 den vpřed
            $currentDate = $currentDate->modify('+1 day');
        }
        return $result;
    }

    public function getSelfDates(): array {
        $result = array();
        $currentDate = clone $this->getDateFrom(); // Klonujeme, abychom neovlivnili původní objekt
        while ($currentDate <= $this->getDateTo()) {
            $result[] = $currentDate->format('d.m.Y');
            // Posuneme se o 1 den vpřed
            $currentDate = $currentDate->modify('+1 day');
        }
        return $result;
    }

    private function getDayShortcut(\DateTime $date): string {
        $shortCuts = array(0 => 'NE', 1 => 'PO', 2 => 'ÚT', 3 => 'ST', 4 => 'ČT', 5 => 'PÁ', 6 => 'SO');
        return $shortCuts[$date->format('w')];
    }

    public function getDateFromDayShortCut(): string {
        return $this->getDayShortcut($this->getDateFrom());
    }

    public function getDateToDayShortCut(): string {
        return $this->getDayShortcut($this->getDateTo());
    }

    /**
     * Vrátí procentuální slevu na základě aktuálního typu "first minute".
     *
     * Tato funkce dynamicky určuje výši procentuální slevy. Primárně se spoléhá na
     * typ "first minute" získaný z metody `getFirstMinuteTypeByTodayDate()`.
     *
     * - Pokud není aktivní žádný typ "first minute" (tj. `self::FIRST_MINUTE_NONE`),
     * funkce vrátí hodnotu uloženou ve vlastnosti `$this->percentDiscount`. To naznačuje,
     * že existuje základní nebo výchozí sleva, která platí, když nejsou aktivní "first minute" nabídky.
     * - Pokud je aktivní `self::FIRST_MINUTE_FIRST`, je vrácena fixní sleva 10 %.
     * - Pokud je aktivní `self::FIRST_MINUTE_SECOND`, je vrácena fixní sleva 5 %.
     *
     * Původní zakomentovaný řádek `//return $this->percentDiscount;` naznačuje,
     * že dříve se sleva mohla jednoduše vracet přímo z vlastnosti. Současná implementace
     * však přidává logiku pro "first minute" slevy.
     *
     * @return float|null Vrátí procentuální slevu jako `float`. Návratový typ `?float`
     * naznačuje, že by funkce mohla vrátit `null`, ale v současné implementaci
     * by měla vždy vrátit `float` (buď 10, 5, nebo hodnotu `$this->percentDiscount`).
     * Pokud `$this->percentDiscount` může být `null`, pak je `?float` správně.
     */
    public function getPercentDiscount(): ?float {
        //return $this->percentDiscount;
        switch ($this->getFirstMinuteTypeByTodayDate()) {
            case self::FIRST_MINUTE_NONE:
                return $this->percentDiscount;
            case self::FIRST_MINUTE_FIRST:
                return 10;
            case self::FIRST_MINUTE_SECOND:
                return 5;
        }
    }

    public function getDiscountRemainTimeText(): string {
        $txt = '';
        switch ($this->getFirstMinuteTypeByTodayDate()) {
            case self::FIRST_MINUTE_NONE:
                $txt = '';
            case self::FIRST_MINUTE_FIRST:
                $txt = '<span> - 10%</span>';
            case self::FIRST_MINUTE_SECOND:
                $txt = '<span> - 5%</span>';
        }
        if ($this->isIsLastMinute()) {
            $txt = $this->getDateFrom()->format('d.m.') . ' - ' . $this->getDateTo()->format('d.m.');
        }
        return $txt;
    }

    public function setPercentDiscount(?float $percentDiscount): self {
        $this->percentDiscount = $percentDiscount;

        return $this;
    }

    /**
     * Zjistí, zda je aktuální datum v období "first minute" (včasné rezervace).
     *
     * Tato funkce využívá interní logiku `getFirstMinuteTypeByTodayDate()` k určení,
     * zda se na aktuální datum vztahuje některá z kategorií "first minute" (např. první nebo druhá vlna).
     * Pokud `getFirstMinuteTypeByTodayDate()` vrátí `self::FIRST_MINUTE_NONE`, znamená to,
     * že žádná "first minute" nabídka není aktivní. V opačném případě je aktivní.
     *
     * Původní zakomentovaná vlastnost `$this->isFirstMinute` naznačuje, že v minulosti
     * mohla být hodnota "first minute" přímo uložena jako vlastnost,
     * nicméně současná implementace ji dynamicky vypočítává.
     *
     * @return bool|null Vrátí `true`, pokud je aktivní jakákoli "first minute" kategorie,
     * jinak `false`. Návratový typ `?bool` (nullable boolean) je zde sice uveden,
     * ale vzhledem k současné implementaci (která vždy vrátí `true` nebo `false`)
     * bude vždy vrácen `bool`.
     */
    public function isIsFirstMinute(): bool {
        //return $this->isFirstMinute;
        switch ($this->getFirstMinuteTypeByTodayDate()) {
            case self::FIRST_MINUTE_NONE:
                return false;
            default:
                return true;
        }
    }

    public function setIsFirstMinute(?bool $isFirstMinute): self {
        $this->isFirstMinute = $isFirstMinute;

        return $this;
    }

    public function isLastOrFirstMinute(): bool {
        return $this->isIsLastMinute() || $this->isIsFirstMinute();
    }

    public function getFirstOrLastMinuteText(): string {
        if ($this->isIsFirstMinute()) {
            return 'Firstminute';
        } else if ($this->isIsLastMinute()) {
            return 'Lastminute';
        }
        return '';
    }

    /**
     * Určuje typ "first minute" na základě aktuálního data vzhledem k předdefinovanému datu termínu.
     *
     * Tato funkce vyhodnocuje aktuální datum vůči počátečnímu roku konkrétního termínu a vrací
     * celé číslo reprezentující kategorii "first minute". To se obvykle používá pro kategorizaci
     * včasných rezervací nebo speciálních nabídek.
     *
     * @return int Vrátí jednu z následujících konstant:
     * - `self::FIRST_MINUTE_FIRST`: Pokud je aktuální rok před rokem termínu a
     * aktuální datum je k nebo před 1. lednem roku termínu.
     * - `self::FIRST_MINUTE_SECOND`: Pokud je aktuální rok stejný jako rok termínu
     * a aktuální měsíc je leden nebo únor (méně než březen).
     * - `self::FIRST_MINUTE_NONE`: Ve všech ostatních případech, což znamená, že se
     * nevztahuje žádná kategorie "first minute".
     *
     * @throws \Exception Pokud `getDateFrom()` nevrátí platný objekt DateTime,
     * ačkoli typová nápověda naznačuje, že by měl.
     */
    public function getFirstMinuteTypeByTodayDate(): int {
        $now = new \DateTime();

        $termYear = intval($this->getDateFrom()->format('Y'));
        $todayYear = intval($now->format('Y'));
        $firstDayOfTermYear = new \DateTime('1.1.' . $termYear);
        $todayMonth = intval($now->format('m'));
        if ($todayYear < $termYear && $now < $firstDayOfTermYear) {
            return self::FIRST_MINUTE_FIRST;
        } elseif ($todayYear == $termYear && $todayMonth < 3) {
            return self::FIRST_MINUTE_SECOND;
        } else {
            return self::FIRST_MINUTE_NONE;
        }
    }

    /**
     * Určuje, zda aktuální datum spadá do období "first minute" (včasné rezervace) pro nadcházející rok.
     *
     * Tato statická funkce kontroluje aktuální datum a rozhoduje, zda se kvalifikuje
     * jako "first minute" datum pro nadcházející roční období. Logika je následující:
     *
     * 1.  **Do konce aktuálního roku:** Pokud je aktuální datum dříve než 1. leden
     * následujícího roku, je považováno za "first minute" datum. To pokrývá
     * celý zbytek aktuálního roku.
     * 2.  **Leden a únor následujícího roku:** Pokud je aktuální měsíc leden nebo
     * únor (tj. měsíc je menší než 3), je datum také považováno za "first minute".
     * Tato podmínka se vyhodnocuje až v případě, že první podmínka není splněna,
     * což znamená, že se již nacházíme v následujícím roce.
     *
     * @return bool Vrátí `true`, pokud aktuální datum spadá do definovaného období
     * "first minute", jinak `false`.
     */
    public static function IsTodayFirstMinuteDate(): bool {
        $now = new \DateTime();

        $todayYear = intval($now->format('Y'));
        $firstDayOfNextYear = new \DateTime('1.1.' . $todayYear + 1);
        $todayMonth = intval($now->format('m'));
        if ($todayMonth > 9 && $now < $firstDayOfNextYear) {
            return true;
        } elseif ($todayMonth < 3) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Ověří, zda datum začátku rezervace/pronájmu spadá do aktuálního kalendářního týdne.
     * * Používá ISO-8601 týdenní formát ('o-W') pro správnou funkčnost
     * i na přelomu roku (pondělí až neděle).
     *
     * @return bool True, pokud datum začátku spadá do probíhajícího týdne, jinak false.
     */
    public function startInCurrentWeek(): bool {
        $now = new \DateTime();
        return $this->getDateFrom()->format("o-W") === $now->format("o-W");
    }
}
