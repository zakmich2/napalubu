<?php

namespace App\Entity;

use App\Repository\NaPalubuOrderPaymentRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuOrderPaymentRepository::class)
 */
class NaPalubuOrderPayment
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="date")
     */
    private $date;

    /**
     * @ORM\Column(type="integer")
     */
    private $prize;

    /**
     * @ORM\ManyToOne(targetEntity=NaPalubuOrder::class, inversedBy="payments")
     */
    private $naPalubuOrder;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $variableSymbol;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getPrize(): ?int
    {
        return $this->prize;
    }

    public function setPrize(int $prize): self
    {
        $this->prize = $prize;

        return $this;
    }

    public function getNaPalubuOrder(): ?NaPalubuOrder
    {
        return $this->naPalubuOrder;
    }

    public function setNaPalubuOrder(?NaPalubuOrder $naPalubuOrder): self
    {
        $this->naPalubuOrder = $naPalubuOrder;

        return $this;
    }

    public function getVariableSymbol(): ?string
    {
        return $this->variableSymbol;
    }

    public function setVariableSymbol(?string $variableSymbol): self
    {
        $this->variableSymbol = $variableSymbol;

        return $this;
    }
}
