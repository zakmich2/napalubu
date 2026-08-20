<?php

namespace App\Entity;

use App\Repository\NaPalubuTempUserDiscountRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuTempUserDiscountRepository::class)
 */
class NaPalubuTempUserDiscount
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
    private $email;

    /**
     * @ORM\ManyToOne(targetEntity=UserDiscount::class, inversedBy="tempNonRegisteredUsers")
     * @ORM\JoinColumn(nullable=false)
     */
    private $discount;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDiscount(): ?UserDiscount
    {
        return $this->discount;
    }

    public function setDiscount(?UserDiscount $discount): self
    {
        $this->discount = $discount;

        return $this;
    }
}
