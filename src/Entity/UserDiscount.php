<?php

namespace App\Entity;

use App\Repository\UserDiscountRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=UserDiscountRepository::class)
 */
class UserDiscount {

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
     * @ORM\Column(type="float", nullable=true)
     */
    private $value;

    /**
     * @ORM\OneToMany(targetEntity=NaPalubuTempUserDiscount::class, mappedBy="discount")
     */
    private $tempNonRegisteredUsers;

    public function __construct()
    {
        $this->tempNonRegisteredUsers = new ArrayCollection();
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

    public function getValue(): ?float {
        return $this->value;
    }

    public function setValue(?float $value): self {
        $this->value = $value;

        return $this;
    }

    public function getDiscountPrize(int $prize): float {
        return $prize * $this->getValue() / 100;
    }

    /**
     * @return Collection<int, NaPalubuTempUserDiscount>
     */
    public function getTempNonRegisteredUsers(): Collection
    {
        return $this->tempNonRegisteredUsers;
    }

    public function addTempNonRegisteredUser(NaPalubuTempUserDiscount $tempNonRegisteredUser): self
    {
        if (!$this->tempNonRegisteredUsers->contains($tempNonRegisteredUser)) {
            $this->tempNonRegisteredUsers[] = $tempNonRegisteredUser;
            $tempNonRegisteredUser->setDiscount($this);
        }

        return $this;
    }

    public function removeTempNonRegisteredUser(NaPalubuTempUserDiscount $tempNonRegisteredUser): self
    {
        if ($this->tempNonRegisteredUsers->removeElement($tempNonRegisteredUser)) {
            // set the owning side to null (unless already changed)
            if ($tempNonRegisteredUser->getDiscount() === $this) {
                $tempNonRegisteredUser->setDiscount(null);
            }
        }

        return $this;
    }

}
