<?php

namespace App\Entity;

use App\Repository\NaPalubuPriceListRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/**
 * @ORM\Entity(repositoryClass=NaPalubuPriceListRepository::class)
 */
class NaPalubuPriceList extends \Symfony\Component\Form\AbstractType {

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonWeekPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonLongWeekendPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonExtraPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonWeekPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonLongWeekendPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonExtraPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonExtraPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonLongWeekendPrize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonWeekPrize;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuBoat::class, mappedBy="PrizeList")
     */
    private $naPalubuBoats;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $mainSeasonName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $mainSeasonFirstDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $mainSeasonSecondDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $topSeasonName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $topSeasonFirstDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $topSeasonSecondDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nextSeasonName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nextSeasonFirstDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nextSeasonSecondDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $weekName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $weekDescription;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $longWeekName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $longWeekDescription;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $shortWeekName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $shortWeekDescription;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $prizeFrom;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row4Name;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row4Description;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row5Name;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row5Description;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row6Name;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $row6Description;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonRow4Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonRow5Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $MainSeasonRow6Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonRow4Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonRow5Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $TopSeasonRow6Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonRow4Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonRow5Prize;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $SecondSeasonRow6Prize;

    public function __construct() {
        $this->naPalubuBoats = new ArrayCollection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getMainSeasonWeekPrize(): ?float {
        return $this->MainSeasonWeekPrize;
    }

    public function getMainSeasonWeekPrizeHTML(): ?string {
        if (!$this->MainSeasonWeekPrize) {
            return '';
        }
        return number_format($this->MainSeasonWeekPrize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonWeekPrize(?float $MainSeasonWeekPrize): self {
        $this->MainSeasonWeekPrize = $MainSeasonWeekPrize;

        return $this;
    }

    public function getMainSeasonLongWeekendPrize(): ?float {
        return $this->MainSeasonLongWeekendPrize;
    }

    public function getMainSeasonLongWeekendPrizeHTML(): ?string {
        if (!$this->MainSeasonLongWeekendPrize) {
            return '';
        }
        return number_format($this->MainSeasonLongWeekendPrize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonLongWeekendPrize(?float $MainSeasonLongWeekendPrize): self {
        $this->MainSeasonLongWeekendPrize = $MainSeasonLongWeekendPrize;

        return $this;
    }

    public function getMainSeasonExtraPrize(): ?float {
        return $this->MainSeasonExtraPrize;
    }

    public function getMainSeasonExtraPrizeHTML(): ?string {
        if (!$this->MainSeasonExtraPrize) {
            return '';
        }
        return number_format($this->MainSeasonExtraPrize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonExtraPrize(?float $MainSeasonExtraPrize): self {
        $this->MainSeasonExtraPrize = $MainSeasonExtraPrize;

        return $this;
    }

    public function getTopSeasonWeekPrize(): ?float {
        return $this->TopSeasonWeekPrize;
    }

    public function getTopSeasonWeekPrizeHTML(): ?string {
        if (!$this->TopSeasonWeekPrize) {
            return '';
        }
        return number_format($this->TopSeasonWeekPrize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonWeekPrize(?float $TopSeasonWeekPrize): self {
        $this->TopSeasonWeekPrize = $TopSeasonWeekPrize;

        return $this;
    }

    public function getTopSeasonLongWeekendPrize(): ?float {
        return $this->TopSeasonLongWeekendPrize;
    }

    public function getTopSeasonLongWeekendPrizeHTML(): ?string {
        if (!$this->TopSeasonLongWeekendPrize) {
            return '';
        }
        return number_format($this->TopSeasonLongWeekendPrize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonLongWeekendPrize(?float $TopSeasonLongWeekendPrize): self {
        $this->TopSeasonLongWeekendPrize = $TopSeasonLongWeekendPrize;

        return $this;
    }

    public function getTopSeasonExtraPrize(): ?float {
        return $this->TopSeasonExtraPrize;
    }

    public function getTopSeasonExtraPrizeHTML(): ?string {
        if (!$this->TopSeasonExtraPrize) {
            return '';
        }
        return number_format($this->TopSeasonExtraPrize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonExtraPrize(?float $TopSeasonExtraPrize): self {
        $this->TopSeasonExtraPrize = $TopSeasonExtraPrize;

        return $this;
    }

    public function getSecondSeasonExtraPrize(): ?float {
        return $this->SecondSeasonExtraPrize;
    }

    public function getSecondSeasonExtraPrizeHTML(): ?string {
        if (!$this->SecondSeasonExtraPrize) {
            return '';
        }
        return number_format($this->SecondSeasonExtraPrize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonExtraPrize(?float $SecondSeasonExtraPrize): self {
        $this->SecondSeasonExtraPrize = $SecondSeasonExtraPrize;

        return $this;
    }

    public function getSecondSeasonLongWeekendPrize(): ?float {
        return $this->SecondSeasonLongWeekendPrize;
    }

    public function getSecondSeasonLongWeekendPrizeHTML(): ?string {
        if (!$this->SecondSeasonLongWeekendPrize) {
            return '';
        }
        return number_format($this->SecondSeasonLongWeekendPrize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonLongWeekendPrize(?float $SecondSeasonLongWeekendPrize): self {
        $this->SecondSeasonLongWeekendPrize = $SecondSeasonLongWeekendPrize;

        return $this;
    }

    public function getSecondSeasonWeekPrize(): ?float {
        return $this->SecondSeasonWeekPrize;
    }

    public function getSecondSeasonWeekPrizeHTML(): ?string {
        if (!$this->SecondSeasonWeekPrize) {
            return '';
        }
        return number_format($this->SecondSeasonWeekPrize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonWeekPrize(?float $SecondSeasonWeekPrize): self {
        $this->SecondSeasonWeekPrize = $SecondSeasonWeekPrize;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuBoat>
     */
    public function getNaPalubuBoats(): Collection {
        return $this->naPalubuBoats;
    }

    public function addNaPalubuBoat(NaPalubuBoat $naPalubuBoat): self {
        if (!$this->naPalubuBoats->contains($naPalubuBoat)) {
            $this->naPalubuBoats[] = $naPalubuBoat;
            $naPalubuBoat->setPrizeList($this);
        }

        return $this;
    }

    public function removeNaPalubuBoat(NaPalubuBoat $naPalubuBoat): self {
        if ($this->naPalubuBoats->removeElement($naPalubuBoat)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuBoat->getPrizeList() === $this) {
                $naPalubuBoat->setPrizeList(null);
            }
        }

        return $this;
    }

    public function getMainSeasonName(): ?string {
        return $this->mainSeasonName;
    }

    public function setMainSeasonName(?string $mainSeasonName): self {
        $this->mainSeasonName = $mainSeasonName;

        return $this;
    }

    public function getMainSeasonFirstDate(): ?string {
        return $this->mainSeasonFirstDate;
    }

    public function setMainSeasonFirstDate(?string $mainSeasonFirstDate): self {
        $this->mainSeasonFirstDate = $mainSeasonFirstDate;

        return $this;
    }

    public function getMainSeasonSecondDate(): ?string {
        return $this->mainSeasonSecondDate;
    }

    public function setMainSeasonSecondDate(?string $mainSeasonSecondDate): self {
        $this->mainSeasonSecondDate = $mainSeasonSecondDate;

        return $this;
    }

    public function getTopSeasonName(): ?string {
        return $this->topSeasonName;
    }

    public function setTopSeasonName(?string $topSeasonName): self {
        $this->topSeasonName = $topSeasonName;

        return $this;
    }

    public function getTopSeasonFirstDate(): ?string {
        return $this->topSeasonFirstDate;
    }

    public function setTopSeasonFirstDate(?string $topSeasonFirstDate): self {
        $this->topSeasonFirstDate = $topSeasonFirstDate;

        return $this;
    }

    public function getTopSeasonSecondDate(): ?string {
        return $this->topSeasonSecondDate;
    }

    public function setTopSeasonSecondDate(?string $topSeasonSecondDate): self {
        $this->topSeasonSecondDate = $topSeasonSecondDate;

        return $this;
    }

    public function getNextSeasonName(): ?string {
        return $this->nextSeasonName;
    }

    public function setNextSeasonName(?string $nextSeasonName): self {
        $this->nextSeasonName = $nextSeasonName;

        return $this;
    }

    public function getNextSeasonFirstDate(): ?string {
        return $this->nextSeasonFirstDate;
    }

    public function setNextSeasonFirstDate(?string $nextSeasonFirstDate): self {
        $this->nextSeasonFirstDate = $nextSeasonFirstDate;

        return $this;
    }

    public function getNextSeasonSecondDate(): ?string {
        return $this->nextSeasonSecondDate;
    }

    public function setNextSeasonSecondDate(?string $nextSeasonSecondDate): self {
        $this->nextSeasonSecondDate = $nextSeasonSecondDate;

        return $this;
    }

    public function getWeekName(): ?string {
        return $this->weekName;
    }

    public function setWeekName(?string $weekName): self {
        $this->weekName = $weekName;

        return $this;
    }

    public function getWeekDescription(): ?string {
        return $this->weekDescription;
    }

    public function setWeekDescription(?string $weekDescription): self {
        $this->weekDescription = $weekDescription;

        return $this;
    }

    public function getLongWeekName(): ?string {
        return $this->longWeekName;
    }

    public function setLongWeekName(?string $longWeekName): self {
        $this->longWeekName = $longWeekName;

        return $this;
    }

    public function getLongWeekDescription(): ?string {
        return $this->longWeekDescription;
    }

    public function setLongWeekDescription(?string $longWeekDescription): self {
        $this->longWeekDescription = $longWeekDescription;

        return $this;
    }

    public function getShortWeekName(): ?string {
        return $this->shortWeekName;
    }

    public function setShortWeekName(?string $shortWeekName): self {
        $this->shortWeekName = $shortWeekName;

        return $this;
    }

    public function getShortWeekDescription(): ?string {
        return $this->shortWeekDescription;
    }

    public function setShortWeekDescription(?string $shortWeekDescription): self {
        $this->shortWeekDescription = $shortWeekDescription;

        return $this;
    }

    public function getPrizeFrom(): ?string {
        return $this->prizeFrom;
    }

    public function setPrizeFrom(string $prizeFrom): self {
        $this->prizeFrom = $prizeFrom;

        return $this;
    }

    public function getRow4Name(): ?string {
        return $this->row4Name;
    }

    public function setRow4Name(?string $row4Name): self {
        $this->row4Name = $row4Name;

        return $this;
    }

    public function getRow4Description(): ?string {
        return $this->row4Description;
    }

    public function setRow4Description(?string $row4Description): self {
        $this->row4Description = $row4Description;

        return $this;
    }

    public function getRow5Name(): ?string {
        return $this->row5Name;
    }

    public function setRow5Name(?string $row5Name): self {
        $this->row5Name = $row5Name;

        return $this;
    }

    public function getRow5Description(): ?string {
        return $this->row5Description;
    }

    public function setRow5Description(?string $row5Description): self {
        $this->row5Description = $row5Description;

        return $this;
    }

    public function getRow6Name(): ?string {
        return $this->row6Name;
    }

    public function setRow6Name(?string $row6Name): self {
        $this->row6Name = $row6Name;

        return $this;
    }

    public function getRow6Description(): ?string {
        return $this->row6Description;
    }

    public function setRow6Description(?string $row6Description): self {
        $this->row6Description = $row6Description;

        return $this;
    }

    public function getMainSeasonRow4Prize(): ?float {
        return $this->MainSeasonRow4Prize;
    }

    public function getMainSeasonRow4PrizeHTML(): ?string {
        if (!$this->MainSeasonRow4Prize) {
            return '';
        }
        return number_format($this->MainSeasonRow4Prize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonRow4Prize(?float $MainSeasonRow4Prize): self {
        $this->MainSeasonRow4Prize = $MainSeasonRow4Prize;

        return $this;
    }

    public function getMainSeasonRow5Prize(): ?float {
        return $this->MainSeasonRow5Prize;
    }

    public function getMainSeasonRow5PrizeHTML(): ?string {
        if (!$this->MainSeasonRow5Prize) {
            return '';
        }
        return number_format($this->MainSeasonRow5Prize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonRow5Prize(?float $MainSeasonRow5Prize): self {
        $this->MainSeasonRow5Prize = $MainSeasonRow5Prize;

        return $this;
    }

    public function getMainSeasonRow6Prize(): ?float {
        return $this->MainSeasonRow6Prize;
    }

    public function getMainSeasonRow6PrizeHTML(): ?string {
        if (!$this->MainSeasonRow6Prize) {
            return '';
        }
        return number_format($this->MainSeasonRow6Prize, 0, ',', ' ') . ' Kč';
    }

    public function setMainSeasonRow6Prize(?float $MainSeasonRow6Prize): self {
        $this->MainSeasonRow6Prize = $MainSeasonRow6Prize;

        return $this;
    }

    public function getTopSeasonRow4Prize(): ?float {
        return $this->TopSeasonRow4Prize;
    }

    public function getTopSeasonRow4PrizeHTML(): ?string {
        if (!$this->TopSeasonRow4Prize) {
            return '';
        }
        return number_format($this->TopSeasonRow4Prize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonRow4Prize(?float $TopSeasonRow4Prize): self {
        $this->TopSeasonRow4Prize = $TopSeasonRow4Prize;

        return $this;
    }

    public function getTopSeasonRow5Prize(): ?float {
        return $this->TopSeasonRow5Prize;
    }

    public function getTopSeasonRow5PrizeHTML(): ?string {
        if (!$this->TopSeasonRow5Prize) {
            return '';
        }
        return number_format($this->TopSeasonRow5Prize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonRow5Prize(?float $TopSeasonRow5Prize): self {
        $this->TopSeasonRow5Prize = $TopSeasonRow5Prize;

        return $this;
    }

    public function getTopSeasonRow6Prize(): ?float {
        return $this->TopSeasonRow6Prize;
    }

    public function getTopSeasonRow6PrizeHTML(): ?string {
        if (!$this->TopSeasonRow6Prize) {
            return '';
        }
        return number_format($this->TopSeasonRow6Prize, 0, ',', ' ') . ' Kč';
    }

    public function setTopSeasonRow6Prize(?float $TopSeasonRow6Prize): self {
        $this->TopSeasonRow6Prize = $TopSeasonRow6Prize;

        return $this;
    }

    public function getSecondSeasonRow4Prize(): ?float {
        return $this->SecondSeasonRow4Prize;
    }

    public function getSecondSeasonRow4PrizeHTML(): ?string {
        if (!$this->SecondSeasonRow4Prize) {
            return '';
        }
        return number_format($this->SecondSeasonRow4Prize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonRow4Prize(?float $SecondSeasonRow4Prize): self {
        $this->SecondSeasonRow4Prize = $SecondSeasonRow4Prize;

        return $this;
    }

    public function getSecondSeasonRow5Prize(): ?float {
        return $this->SecondSeasonRow5Prize;
    }

    public function getSecondSeasonRow5PrizeHTML(): ?string {
        if (!$this->SecondSeasonRow5Prize) {
            return '';
        }
        return number_format($this->SecondSeasonRow5Prize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonRow5Prize(?float $SecondSeasonRow5Prize): self {
        $this->SecondSeasonRow5Prize = $SecondSeasonRow5Prize;

        return $this;
    }

    public function getSecondSeasonRow6Prize(): ?float {
        return $this->SecondSeasonRow6Prize;
    }

    public function getSecondSeasonRow6PrizeHTML(): ?string {
        if (!$this->SecondSeasonRow6Prize) {
            return '';
        }
        return number_format($this->SecondSeasonRow6Prize, 0, ',', ' ') . ' Kč';
    }

    public function setSecondSeasonRow6Prize(?float $SecondSeasonRow6Prize): self {
        $this->SecondSeasonRow6Prize = $SecondSeasonRow6Prize;

        return $this;
    }

    public function showRow4(): bool {
        if (!$this->getRow4Name() && !$this->getRow4Description()){
            return false;
        }
        if (!$this->getMainSeasonRow4Prize() && !$this->getTopSeasonRow4Prize() && !$this->getSecondSeasonRow4Prize()){
            return false;
        }
        return true;
    }
    
    public function showRow5(): bool {
        if (!$this->getRow5Name() && !$this->getRow5Description()){
            return false;
        }
        if (!$this->getMainSeasonRow5Prize() && !$this->getTopSeasonRow5Prize() && !$this->getSecondSeasonRow5Prize()){
            return false;
        }
        return true;
    }
    
    public function showRow6(): bool {
        if (!$this->getRow6Name() && !$this->getRow6Description()){
            return false;
        }
        if (!$this->getMainSeasonRow6Prize() && !$this->getTopSeasonRow6Prize() && !$this->getSecondSeasonRow6Prize()){
            return false;
        }
        return true;
    }
    
    public function showMainSeasonCol(): bool {
        if (!$this->getMainSeasonName()){
            return false;
        }
        if (!$this->getMainSeasonRow4Prize() 
                && !$this->getMainSeasonRow5Prize() 
                && !$this->getMainSeasonRow6Prize()
                && !$this->getMainSeasonExtraPrize()
                && !$this->getMainSeasonLongWeekendPrize()
                && !$this->getMainSeasonWeekPrize()){
            return false;
        }
        return true;
    }
    
    public function showTopSeasonCol(): bool {
        if (!$this->getTopSeasonName()){
            return false;
        }
        if (!$this->getTopSeasonRow4Prize() 
                && !$this->getTopSeasonRow5Prize() 
                && !$this->getTopSeasonRow6Prize()
                && !$this->getTopSeasonExtraPrize()
                && !$this->getTopSeasonLongWeekendPrize()
                && !$this->getTopSeasonWeekPrize()){
            return false;
        }
        return true;
    }
    
    public function showSecondSeasonCol(): bool {
        if (!$this->getNextSeasonName()){
            return false;
        }
        if (!$this->getSecondSeasonRow4Prize() 
                && !$this->getSecondSeasonRow5Prize() 
                && !$this->getSecondSeasonRow6Prize()
                && !$this->getSecondSeasonExtraPrize()
                && !$this->getSecondSeasonLongWeekendPrize()
                && !$this->getSecondSeasonWeekPrize()){
            return false;
        }
        return true;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('MainSeasonWeekPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Main Season Week Prize'
                ])
                ->add('MainSeasonLongWeekendPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Main Season Long Weekend Prize'
                ])
                ->add('MainSeasonExtraPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Main Season Extra Prize'
                ])
                ->add('TopSeasonWeekPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Top Season Week Prize'
                ])
                ->add('TopSeasonLongWeekendPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Top Season Long Weekend Prize'
                ])
                ->add('TopSeasonExtraPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Top Season Extra Prize'
                ])
                ->add('SecondSeasonExtraPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Second Season Extra Prize'
                ])
                ->add('SecondSeasonLongWeekendPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Second Season Long Weekend Prize'
                ])
                ->add('SecondSeasonWeekPrize', NumberType::class, [
                    'required' => false,
                    'label' => 'Second Season Week Prize'
                ])
                ->add('mainSeasonName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('mainSeasonFirstDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('mainSeasonSecondDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('topSeasonName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('topSeasonFirstDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('topSeasonSecondDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('nextSeasonName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('nextSeasonFirstDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('nextSeasonSecondDate', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('weekName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('weekDescription', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('longWeekName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('longWeekDescription', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('shortWeekName', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('shortWeekDescription', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row4Name', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row4Description', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row5Name', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row5Description', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row6Name', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('row6Description', TextType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('MainSeasonRow4Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('MainSeasonRow5Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('MainSeasonRow6Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('TopSeasonRow4Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('TopSeasonRow5Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('TopSeasonRow6Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('SecondSeasonRow4Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('SecondSeasonRow5Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('SecondSeasonRow6Prize', NumberType::class, [
                    'required' => false,
                    'label' => ''
                ])
                ->add('prizeFrom', TextType::class, [
                    'required' => true,
                    'label' => 'Cena od',
                    'help' => 'např.: 5000 / den'
                ])
                ->add('savePrizeList', SubmitType::class, ['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver) {
        $resolver->setDefaults([
            'data_class' => NaPalubuPriceList::class,
        ]);
    }

}
