<?php

namespace App\Entity;

use App\Repository\NaPalubuOperatorOrganizationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuOperatorOrganizationRepository::class)
 */
class NaPalubuOperatorOrganization
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $address;

    /**
     * @ORM\Column(type="integer")
     */
    private $postalCode;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $city;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $identificationNumber;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $writedAt;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $email;

    /**
     * @ORM\Column(type="boolean")
     */
    private $payerDPH;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuBoat::class, mappedBy="operator")
     */
    private $naPalubuBoats;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubu_User::class, inversedBy="naPalubuOperatorOrganizations")
     */
    private $responsiblePerson;

    public function __construct()
    {
        $this->naPalubuBoats = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getPostalCode(): ?int
    {
        return $this->postalCode;
    }

    public function setPostalCode(int $postalCode): self
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getIdentificationNumber(): ?string
    {
        return $this->identificationNumber;
    }

    public function setIdentificationNumber(string $identificationNumber): self
    {
        $this->identificationNumber = $identificationNumber;

        return $this;
    }

    public function getWritedAt(): ?string
    {
        return $this->writedAt;
    }

    public function setWritedAt(string $writedAt): self
    {
        $this->writedAt = $writedAt;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function isPayerDPH(): ?bool
    {
        return $this->payerDPH;
    }

    public function setPayerDPH(bool $payerDPH): self
    {
        $this->payerDPH = $payerDPH;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuBoat>
     */
    public function getNaPalubuBoats(): Collection
    {
        return $this->naPalubuBoats;
    }

    public function addNaPalubuBoat(NaPalubuBoat $naPalubuBoat): self
    {
        if (!$this->naPalubuBoats->contains($naPalubuBoat)) {
            $this->naPalubuBoats[] = $naPalubuBoat;
            $naPalubuBoat->setOperator($this);
        }

        return $this;
    }

    public function removeNaPalubuBoat(NaPalubuBoat $naPalubuBoat): self
    {
        if ($this->naPalubuBoats->removeElement($naPalubuBoat)) {
            // set the owning side to null (unless already changed)
            if ($naPalubuBoat->getOperator() === $this) {
                $naPalubuBoat->setOperator(null);
            }
        }

        return $this;
    }

    public function getResponsiblePerson(): ?NaPalubu_User
    {
        return $this->responsiblePerson;
    }

    public function setResponsiblePerson(?NaPalubu_User $responsiblePerson): self
    {
        $this->responsiblePerson = $responsiblePerson;

        return $this;
    }
}
