<?php

namespace App\Entity;

use App\Repository\NaPalubuBoatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\NaPalubuHarbour;
use App\Entity\NaPalubuOperatorOrganization;

/**
 * @ORM\Entity(repositoryClass=NaPalubuBoatRepository::class)
 */
class NaPalubuBoat extends \Symfony\Component\Form\AbstractType {

    public const LICENCE_TYPE_ID_NO_LICENCE = 1;
    public const LICENCE_TYPE_ID_LICENCE_VMP = 2;
    public const LICENCE_TYPE_ID_WITH_CAPTAIN = 3;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Name;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Type;

    /**
     * @ORM\Column(type="text", length=65535)
     */
    private $Description;

    /**
     * @ORM\Column(type="integer")
     */
    private $LicenceTypeId;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Evidence;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Length;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Width;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $MaxDive;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $HeightAboveWaterLevel;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Presure;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $HullConstruction;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Engine;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Speed;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $RoomCount;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $MaxPersons;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $BedsCount;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Anchors;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuBoatEquipment::class)
     */
    private $Equipments;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOrder::class, mappedBy="boat")
     */
    private $naPalubuOrders;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuHarbour::class, inversedBy="boats")
     * @ORM\JoinColumn(nullable=false)
     */
    private $naPalubuHarbour;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuOrderTerm::class, mappedBy="boat")
     */
    private $naPalubuOrderTerms;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuOperatorOrganization::class, inversedBy="naPalubuBoats")
     * @ORM\JoinColumn(nullable=false)
     */
    private $operator;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $guarantee;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuPriceList::class, inversedBy="naPalubuBoats")
     */
    private $PrizeList;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuAdditionalService::class, inversedBy="boats")
     */
    private $aditionallServices;

    /**
     * @ORM\Column(type="integer")
     */
    private $orderNum;

    public function __construct()
    {
        $this->Equipments = new ArrayCollection();
        $this->naPalubuOrders = new ArrayCollection();
        $this->naPalubuOrderTerms = new ArrayCollection();
        $this->aditionallServices = new ArrayCollection();
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getName(): ?string {
        return $this->Name;
    }

    public function setName(string $Name): self {
        $this->Name = $Name;

        return $this;
    }

    public function getType(): ?string {
        return $this->Type;
    }

    public function setType(string $Type): self {
        $this->Type = $Type;

        return $this;
    }

    public function getDescription(): ?string {
        return $this->Description;
    }

    public function setDescription(string $Description): self {
        $this->Description = $Description;

        return $this;
    }

    public function getLicenceTypeId(): ?int {
        return $this->LicenceTypeId;
    }

    public function setLicenceTypeId(int $LicenceTypeId): self {
        $this->LicenceTypeId = $LicenceTypeId;

        return $this;
    }

    public function getEvidence(): ?string {
        return $this->Evidence;
    }

    public function setEvidence(string $Evidence): self {
        $this->Evidence = $Evidence;

        return $this;
    }

    public function getLength(): ?string {
        return $this->Length;
    }

    public function setLength(string $Length): self {
        $this->Length = $Length;

        return $this;
    }

    public function getWidth(): ?string {
        return $this->Width;
    }

    public function setWidth(string $Width): self {
        $this->Width = $Width;

        return $this;
    }

    public function getMaxDive(): ?string {
        return $this->MaxDive;
    }

    public function setMaxDive(string $MaxDive): self {
        $this->MaxDive = $MaxDive;

        return $this;
    }

    public function getHeightAboveWaterLevel(): ?string {
        return $this->HeightAboveWaterLevel;
    }

    public function setHeightAboveWaterLevel(string $HeightAboveWaterLevel): self {
        $this->HeightAboveWaterLevel = $HeightAboveWaterLevel;

        return $this;
    }

    public function getPresure(): ?string {
        return $this->Presure;
    }

    public function setPresure(string $Presure): self {
        $this->Presure = $Presure;

        return $this;
    }

    public function getHullConstruction(): ?string {
        return $this->HullConstruction;
    }

    public function setHullConstruction(string $HullConstruction): self {
        $this->HullConstruction = $HullConstruction;

        return $this;
    }

    public function getEngine(): ?string {
        return $this->Engine;
    }

    public function setEngine(string $Engine): self {
        $this->Engine = $Engine;

        return $this;
    }

    public function getSpeed(): ?string {
        return $this->Speed;
    }

    public function setSpeed(string $Speed): self {
        $this->Speed = $Speed;

        return $this;
    }

    public function getRoomCount(): ?string {
        return $this->RoomCount;
    }

    public function setRoomCount(string $RoomCount): self {
        $this->RoomCount = $RoomCount;

        return $this;
    }

    public function getMaxPersons(): ?string {
        return $this->MaxPersons;
    }

    public function setMaxPersons(string $MaxPersons): self {
        $this->MaxPersons = $MaxPersons;

        return $this;
    }

    public function getBedsCount(): ?string {
        return $this->BedsCount;
    }

    public function setBedsCount(string $BedsCount): self {
        $this->BedsCount = $BedsCount;

        return $this;
    }

    public function getAnchors(): ?string {
        return $this->Anchors;
    }

    public function setAnchors(string $Anchors): self {
        $this->Anchors = $Anchors;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuBoatEquipment>
     */
    public function getEquipments(): Collection {
        return $this->Equipments;
    }
    
    public function getBoatEquipments(): array {
        $collection = array();
        foreach ($this->Equipments as $equip) {
            if ($equip->getType() == NaPalubuBoatEquipment::TYPE_BOAT_EQUIPMENT){
                $collection[] = $equip;
            }
        }
        return $collection;
    }
    
    public function getKitchenEquipments(): array {
        $collection = array();
        foreach ($this->Equipments as $equip) {
            if ($equip->getType() == NaPalubuBoatEquipment::TYPE_KITCHEN_EQUIPMENT){
                $collection[] = $equip;
            }
        }
        return $collection;
    }
    
    public function getBoatDescriptionEquipments(): array {
        $collection = array();
        foreach ($this->Equipments as $equip) {
            if ($equip->getType() == NaPalubuBoatEquipment::TYPE_DESCRIPTION){
                $collection[] = $equip;
            }
        }
        return $collection;
    }
    
    public function getBoatTechnicalEquipments(): array {
        $collection = array();
        foreach ($this->Equipments as $equip) {
            if ($equip->getType() == NaPalubuBoatEquipment::TYPE_TECHNICAL_SPECIFICATION){
                $collection[] = $equip;
            }
        }
        return $collection;
    }

    public function addEquipment(NaPalubuBoatEquipment $equipment): self {
        if (!$this->Equipments->contains($equipment)) {
            $this->Equipments[] = $equipment;
        }

        return $this;
    }

    public function removeEquipment(NaPalubuBoatEquipment $equipment): self {
        $this->Equipments->removeElement($equipment);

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
            $naPalubuOrder->setBoat($this);
        }

        return $this;
    }

    public function removeNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if ($this->naPalubuOrders->removeElement($naPalubuOrder)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuOrder->getBoat() === $this) {
                $naPalubuOrder->setBoat(null);
            }
        }

        return $this;
    }

    public function getNaPalubuHarbour(): ?NaPalubuHarbour {
        return $this->naPalubuHarbour;
    }

    public function setNaPalubuHarbour(?NaPalubuHarbour $naPalubuHarbour): self {
        $this->naPalubuHarbour = $naPalubuHarbour;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuOrderTerm>
     */
    public function getNaPalubuOrderTerms(): Collection {
        return $this->naPalubuOrderTerms;
    }

    public function addNaPalubuOrderTerm(NaPalubuOrderTerm $naPalubuOrderTerm): self {
        if (!$this->naPalubuOrderTerms->contains($naPalubuOrderTerm)) {
            $this->naPalubuOrderTerms[] = $naPalubuOrderTerm;
            $naPalubuOrderTerm->setBoat($this);
        }

        return $this;
    }

    public function removeNaPalubuOrderTerm(NaPalubuOrderTerm $naPalubuOrderTerm): self {
        if ($this->naPalubuOrderTerms->removeElement($naPalubuOrderTerm)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuOrderTerm->getBoat() === $this) {
                $naPalubuOrderTerm->setBoat(null);
            }
        }

        return $this;
    }

    public function getOperator(): ?NaPalubuOperatorOrganization {
        return $this->operator;
    }

    public function setOperator(?NaPalubuOperatorOrganization $operator): self {
        $this->operator = $operator;

        return $this;
    }

    public function getGuarantee(): ?int {
        return $this->guarantee;
    }

    public function setGuarantee(?int $guarantee): self {
        $this->guarantee = $guarantee;

        return $this;
    }

    public function getMainImagePicture(): string {
        return 'images/boats/' . $this->getId() . '/titulka.jpg';
    }

    public function getPrizeList(): ?NaPalubuPriceList {
        return $this->PrizeList;
    }

    public function setPrizeList(?NaPalubuPriceList $PrizeList): self {
        $this->PrizeList = $PrizeList;

        return $this;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('name', TextType::class, ['required' => true, 'label' => 'Jméno lodi'])
                ->add('type', TextType::class, ['required' => true, 'label' => 'Výrobce, typ'])
                ->add('description', TextAreaType::class, ['required' => false, 'label' => 'Popis'])
                ->add('LicenceTypeId', ChoiceType::class, [
                    'label' => 'Požadovaná licence',
                    'choices' => [
                        'napalubu.nolicence' => self::LICENCE_TYPE_ID_NO_LICENCE,
                        'napalubu.vmp' => self::LICENCE_TYPE_ID_LICENCE_VMP,
                        'napalubu.withcaptain' => self::LICENCE_TYPE_ID_WITH_CAPTAIN,
                    ],
                    'attr' => ['class' => 'form-control']
                ])
                ->add('Evidence', TextType::class, [
                    'label' => 'Evidenční označení'
                ])
                ->add('Length', TextType::class, [
                    'label' => 'Délka'
                ])
                ->add('Width', TextType::class, [
                    'label' => 'Šířka'
                ])
                ->add('MaxDive', TextType::class, [
                    'label' => 'Ponor'
                ])
                ->add('HeightAboveWaterLevel', TextType::class, [
                    'label' => 'Výška nad hladinou'
                ])
                ->add('Presure', TextType::class, [
                    'label' => 'Výtlak'
                ])
                ->add('HullConstruction', TextType::class, [
                    'label' => 'Konstrukce trupu'
                ])
                ->add('Engine', TextType::class, [
                    'label' => 'Motor'
                ])
                ->add('Speed', TextType::class, [
                    'label' => 'Rychlost'
                ])
                ->add('RoomCount', TextType::class, [
                    'label' => 'Počet kajut'
                ])
                ->add('MaxPersons', TextType::class, [
                    'label' => 'Maximum osob'
                ])
                ->add('BedsCount', TextType::class, [
                    'label' => 'Počet postelí'
                ])
                ->add('Anchors', TextType::class, [
                    'label' => 'Kotvy'
                ])
                ->add('guarantee', IntegerType::class, [
                    'label' => 'Kauce',
                    'required' => false
                ])
                ->add('naPalubuHarbour', EntityType::class, [
                    'class' => NaPalubuHarbour::class,
                    'choice_label' => 'name', // assuming the harbour entity has a 'name' field to display
                    'label' => 'Kotviště',
                    'attr' => ['class' => 'form-control']
                ])
                ->add('Operator', EntityType::class, [
                    'class' => NaPalubuOperatorOrganization::class,
                    'choice_label' => 'name', // assuming the harbour entity has a 'name' field to display
                    'label' => 'Správce',
                    'attr' => ['class' => 'form-control']
                ])
                ->add('save', SubmitType::class, ['label' => 'Uložit'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver) {
        $resolver->setDefaults([
            'data_class' => NaPalubuBoat::class,
        ]);
    }

    /**
     * @return Collection<int, NaPalubuAdditionalService>
     */
    public function getAditionallServices(): Collection
    {
        return $this->aditionallServices;
    }

    public function addAditionallService(NaPalubuAdditionalService $aditionallService): self
    {
        if (!$this->aditionallServices->contains($aditionallService)) {
            $this->aditionallServices[] = $aditionallService;
        }

        return $this;
    }

    public function removeAditionallService(NaPalubuAdditionalService $aditionallService): self
    {
        $this->aditionallServices->removeElement($aditionallService);

        return $this;
    }

    public function getOrderNum(): ?int
    {
        return $this->orderNum;
    }

    public function setOrderNum(int $orderNum): self
    {
        $this->orderNum = $orderNum;

        return $this;
    }

}
