<?php

namespace App\Entity;

use App\Repository\NaPalubuOrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\NaPalubuAdditionalService;

/**
 * @ORM\Entity(repositoryClass=NaPalubuOrderRepository::class)
 */
class NaPalubuOrder {

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="datetime")
     */
    private $dateCreated;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubu_User::class, inversedBy="naPalubuOrders")
     * @ORM\JoinColumn(nullable=false)
     */
    private $relation;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuBoat::class, inversedBy="naPalubuOrders")
     * @ORM\JoinColumn(nullable=false)
     */
    private $boat;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuOrderTerm::class, inversedBy="naPalubuOrders")
     * @ORM\JoinColumn(nullable=false)
     */
    private $term;

    /**
     * @ORM\Column(type="integer")
     */
    private $number;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $state;

    /**
     * @ORM\Column(type="float")
     */
    private $prize;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOrderPayment::class, mappedBy="naPalubuOrder")
     */
    private $payments;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuAdditionalService::class, inversedBy="naPalubuOrders")
     */
    private $AdditionalServices;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $discount;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $discountName;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $Message;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $sentEmailNumber;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuSentEmail::class, inversedBy="naPalubuOrders")
     */
    private $sentEmails;

    public function __construct() {
        $this->payments = new ArrayCollection();
        $this->AdditionalServices = new ArrayCollection();
        $this->sentEmails = new ArrayCollection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getDateCreated(): ?\DateTimeInterface {
        return $this->dateCreated;
    }

    public function setDateCreated(\DateTimeInterface $dateCreated): self {
        $this->dateCreated = $dateCreated;

        return $this;
    }

    public function getRelation(): ?NaPalubu_User {
        return $this->relation;
    }

    public function setRelation(?NaPalubu_User $relation): self {
        $this->relation = $relation;

        return $this;
    }

    public function getBoat(): ?NaPalubuBoat {
        return $this->boat;
    }

    public function setBoat(?NaPalubuBoat $boat): self {
        $this->boat = $boat;

        return $this;
    }

    public function getTerm(): ?NaPalubuOrderTerm {
        return $this->term;
    }

    public function setTerm(?NaPalubuOrderTerm $term): self {
        $this->term = $term;

        return $this;
    }

    public function getNumber(): ?int {
        return $this->number;
    }

    public function setNumber(int $number): self {
        $this->number = $number;

        return $this;
    }

    public function getState(): ?string {
        return $this->state;
    }

    public function setState(string $state): self {
        $this->state = $state;

        return $this;
    }

    public function getPrize(): ?float {
        return $this->prize;
    }

    public function setPrize(float $prize): self {
        $this->prize = $prize;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuOrderPayment>
     */
    public function getPayments(): Collection {
        return $this->payments;
    }
    
    public function getLastPayment(): ?NaPalubuOrderPayment{
        return $this->getPayments()[count($this->getPayments()) - 1];
    }

    public function addPayment(NaPalubuOrderPayment $payment): self {
        if (!$this->payments->contains($payment)) {
            $this->payments[] = $payment;
            $payment->setNaPalubuOrder($this);
        }

        return $this;
    }

    public function removePayment(NaPalubuOrderPayment $payment): self {
        if ($this->payments->removeElement($payment)) {
            // set the owning side to null (unless already changed)
            if ($payment->getNaPalubuOrder() === $this) {
                $payment->setNaPalubuOrder(null);
            }
        }

        return $this;
    }

    public function RemainsPay(): int {
        return $this->getPrize() - $this->PaidByNow();
    }

    public function PaidByNow(): int {
        if ($this->getPayments()) {
            $sum = 0;
            foreach ($this->getPayments() as $payment) {
                $sum += $payment->getPrize();
            }
            return $sum;
        }
        return 0;
    }
    
    public function getPaidByNowPercentage(float $value): int{
        $del = $value / $this->PaidByNow();
        return 100 / $del;
    }

    public function GetLastPaymentDate(): ?\DateTimeInterface {
        if ($this->getPayments()) {
            $date;
            foreach ($this->getPayments() as $payment) {
                $date = $payment->getDate();
            }
            return $date;
        }
        return null;
    }

    /**
     * @return Collection<int, NaPalubuAdditionalService>
     */
    public function getAdditionalServices(): Collection {
        return $this->AdditionalServices;
    }

    public function addAdditionalService(NaPalubuAdditionalService $additionalService): self {
        if (!$this->AdditionalServices->contains($additionalService)) {
            $this->AdditionalServices[] = $additionalService;
        }

        return $this;
    }

    public function removeAdditionalService(NaPalubuAdditionalService $additionalService): self {
        $this->AdditionalServices->removeElement($additionalService);

        return $this;
    }

    public function getYearNumber(): int {
        return intval($this->getDateCreated()->format('Y'));
    }

    /**
     * Vraci cislo objednavky (faktury) i s rokem.
     * @return string
     */
    public function getOrderNumber($withDash = true): string {
        $dash = '';
        if ($withDash) {
            $dash = '-';
        }
        return $this->getYearNumber() . $dash . str_pad($this->getNumber(), 3, '0', STR_PAD_LEFT);
    }

    /**
     * * GetRemainsDayToTermStart * 
     * * Tato funkce vypočítá počet dní, které zbývají do začátku termínu. * 
     * * @return int Počet dní zbývajících do začátku termínu. 
     */
    public function GetRemainsDayToTermStart(): int {
        $today = new \DateTime();
        // Získej datum začátku termínu 
        $termStartDate = $this->getTerm()->getDateFrom();
        // Vypočítej rozdíl mezi aktuálním datem a datem začátku termínu 
        $interval = $today->diff($termStartDate);
        // Pokud je termín již v minulosti, vrať 0 
        if ($termStartDate < $today) {
            return 0;
        }

        return $interval->days;
    }

    /**
     * Určí procento zálohové faktury na základě rozdílu mezi datem vytvoření
     * a počátkem termínu.
     *
     * - Pokud je rozdíl více než 30 dní, vrací se 50 %.
     * - Pokud je rozdíl 30 dní nebo méně, vrací se 100 %.
     * - Pokud chybí datum vytvoření nebo počáteční datum termínu, vrací se 0 %.
     *
     * @return int Procentuální hodnota zálohové faktury (0, 50 nebo 100).
     */
    public function GetDepositInvoicePercentage(): int {
        $created = $this->getDateCreated();
        $dateFrom = $this->getTerm()->getDateFrom();

        if (!$created || !$dateFrom) {
            return 0; //
        }

        $diff = $dateFrom->diff($created); // vrací DateInterval
        $days = (int) $diff->days;

        if ($days > 28) {
            return 50;
        }

        return 100;
    }

    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    public function setDiscount(?float $discount): self
    {
        $this->discount = $discount;

        return $this;
    }
    
    public function getDiscountInKc(): ?float{
        $percentDiscount = $this->getDiscount();
        $discount = 0;
        if ($percentDiscount > 0) {
            $discount = $this->getTerm()->getPrize() * ($percentDiscount / 100);
            $discount = round($discount);
        }
        return $discount;
    }

    public function getDiscountName(): ?string
    {
        return $this->discountName;
    }

    public function setDiscountName(?string $discountName): self
    {
        $this->discountName = $discountName;

        return $this;
    }

    public function isCanceled(): bool{
        return $this->getState() == 'canceled';
    }
    
    public function isUnpaid():bool{
        return $this->getState() == \App\Service\OrderService::ORDER_STATE_UNPAYED;
    }

    public function getMessage(): ?string
    {
        return $this->Message;
    }

    public function setMessage(?string $Message): self
    {
        $this->Message = $Message;

        return $this;
    }
    
    /*
     * Vrati styl pro css, podle stavu objednavky. Pokud je po splatnosti, tak cervena.
     */
    public function getColorOnState(): string{
        switch ($this->getState()){
            case \App\Service\OrderService::ORDER_STATE_UNPAYED:
                return 'color: red';
            default:
                return '';
        }
    }
    
    /*
     * Vraci true, pokud uz byla objednavka zaplacena cela. Jinak false.
     */
    public function isFullyPaid(): bool{
        if ($this->getPrize() <= $this->PaidByNow()){
            return true;
        }
        return false;
    }

    public function getSentEmailNumber(): ?int
    {
        return $this->sentEmailNumber;
    }

    public function setSentEmailNumber(?int $sentEmailNumber): self
    {
        $this->sentEmailNumber = $sentEmailNumber;

        return $this;
    }
    
    /**
     * Ověří, zda byla objednávka vytvořena 28 dní nebo méně před začátkem plavby.
     * * Tato metoda slouží k rozlišení mezi včasnou rezervací a rezervací "na poslední chvíli",
     * což může ovlivnit výběr e-mailové šablony nebo platební podmínky.
     *
     * @return bool Vrací true, pokud je rozdíl <= 28 dní nebo pokud termín již nastal.
     */
    public function isOrdered28DaysBefore():bool{
        $orderDate = $this->getDateCreated();
        $dateFrom = $this->getTerm()->getDateFrom();

        // Vypočítáme rozdíl mezi dneškem a začátkem plavby
        $diff = $orderDate->diff($dateFrom);

        // diff->days vrací absolutní počet dní
        // diff->invert říká, jestli je datum v minulosti (1) nebo budoucnosti (0)
        $daysRemaining = $diff->days;

        if ($diff->invert === 1 || $daysRemaining <= 28) {
            // Méně než 28 dní (včetně) nebo už plavba začala
            return true;
        } else {
            // Více než 28 dní před plavbou
            return false;
        }
    }
    
    public function isAllowedSentSecondPaymentInfoEmail(): bool{
        if ($this->getSentEmailNumber() && $this->getSentEmailNumber() === \App\Service\OrderService::ORDER_MAIL_STATE_SECOND_PAYMENT_INFO){
            return false;
        }
        if ($this->RemainsPay() == 0){
            return false;
        }
        return true;
    }

    /**
     * @return Collection<int, NaPalubuSentEmail>
     */
    public function getSentEmails(): Collection
    {
        return $this->sentEmails;
    }

    public function addSentEmail(NaPalubuSentEmail $sentEmail): self
    {
        if (!$this->sentEmails->contains($sentEmail)) {
            $this->sentEmails[] = $sentEmail;
        }

        return $this;
    }

    public function removeSentEmail(NaPalubuSentEmail $sentEmail): self
    {
        $this->sentEmails->removeElement($sentEmail);

        return $this;
    }
}
