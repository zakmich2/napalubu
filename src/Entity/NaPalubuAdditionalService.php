<?php

namespace App\Entity;

use App\Repository\NaPalubuAdditionalServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuAdditionalServiceRepository::class)
 */
class NaPalubuAdditionalService{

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
     * @ORM\Column(type="integer")
     */
    private $Prize;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuOrder::class, mappedBy="AdditionalServices")
     */
    private $naPalubuOrders;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $photo;

    /**
     * @ORM\Column(type="boolean")
     */
    private $perDay;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuBoat::class, mappedBy="aditionallServices")
     */
    private $boats;

    public function __construct() {
        $this->naPalubuOrders = new ArrayCollection();
        $this->boats = new ArrayCollection();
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

    public function getPrize(): ?int {
        return $this->Prize;
    }

    public function getTotalPrize(int $days = 0): float {
        if ($this->getPerDay()) {
            return $this->getPrize() * $days;
        } else {
            return $this->getPrize();
        }
    }

    public function setPrize(int $Prize): self {
        $this->Prize = $Prize;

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
            $naPalubuOrder->addAdditionalService($this);
        }

        return $this;
    }

    public function removeNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self {
        if ($this->naPalubuOrders->removeElement($naPalubuOrder)) {
            $naPalubuOrder->removeAdditionalService($this);
        }

        return $this;
    }

    public function getPhoto(): ?string {
        return $this->photo;
    }

    public function setPhoto(?string $photo): self {
        $this->photo = $photo;

        return $this;
    }

    public function getPerDay(): ?bool {
        return $this->perDay;
    }

    public function setPerDay(?bool $perDay): self {
        $this->perDay = $perDay;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuBoat>
     */
    public function getBoats(): Collection
    {
        return $this->boats;
    }

    public function addBoat(NaPalubuBoat $boat): self
    {
        if (!$this->boats->contains($boat)) {
            $this->boats[] = $boat;
            $boat->addAditionallService($this);
        }

        return $this;
    }

    public function removeBoat(NaPalubuBoat $boat): self
    {
        if ($this->boats->removeElement($boat)) {
            $boat->removeAditionallService($this);
        }

        return $this;
    }
}
