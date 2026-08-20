<?php

namespace App\Entity;

use App\Repository\NaPalubuSentEmailRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NaPalubuSentEmailRepository::class)
 */
class NaPalubuSentEmail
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
    private $emailFrom;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $emailTo;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $emailSubject;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $emailContent;

    /**
     * @ORM\Column(type="datetime")
     */
    private $dateTimeSent;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $emailCC;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $emailBCC;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $emailAttachment;

    /**
     * @ORM\ManyToMany(targetEntity=NaPalubuOrder::class, mappedBy="sentEmails")
     */
    private $naPalubuOrders;

    public function __construct()
    {
        $this->naPalubuOrders = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmailFrom(): ?string
    {
        return $this->emailFrom;
    }

    public function setEmailFrom(string $emailFrom): self
    {
        $this->emailFrom = $emailFrom;

        return $this;
    }

    public function getEmailTo(): ?string
    {
        return $this->emailTo;
    }

    public function setEmailTo(string $emailTo): self
    {
        $this->emailTo = $emailTo;

        return $this;
    }

    public function getEmailSubject(): ?string
    {
        return $this->emailSubject;
    }

    public function setEmailSubject(string $emailSubject): self
    {
        $this->emailSubject = $emailSubject;

        return $this;
    }

    public function getEmailContent(): ?string
    {
        return $this->emailContent;
    }

    public function setEmailContent(?string $emailContent): self
    {
        $this->emailContent = $emailContent;

        return $this;
    }

    public function getDateTimeSent(): ?\DateTimeInterface
    {
        return $this->dateTimeSent;
    }

    public function setDateTimeSent(\DateTimeInterface $dateTimeSent): self
    {
        $this->dateTimeSent = $dateTimeSent;

        return $this;
    }

    public function getEmailCC(): ?string
    {
        return $this->emailCC;
    }

    public function setEmailCC(string $emailCC): self
    {
        $this->emailCC = $emailCC;

        return $this;
    }

    public function getEmailBCC(): ?string
    {
        return $this->emailBCC;
    }

    public function setEmailBCC(?string $emailBCC): self
    {
        $this->emailBCC = $emailBCC;

        return $this;
    }

    public function getEmailAttachment(): ?string
    {
        return $this->emailAttachment;
    }

    public function setEmailAttachment(?string $emailAttachment): self
    {
        $this->emailAttachment = $emailAttachment;

        return $this;
    }

    /**
     * @return Collection<int, NaPalubuOrder>
     */
    public function getNaPalubuOrders(): Collection
    {
        return $this->naPalubuOrders;
    }

    public function addNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self
    {
        if (!$this->naPalubuOrders->contains($naPalubuOrder)) {
            $this->naPalubuOrders[] = $naPalubuOrder;
            $naPalubuOrder->addSentEmail($this);
        }

        return $this;
    }

    public function removeNaPalubuOrder(NaPalubuOrder $naPalubuOrder): self
    {
        if ($this->naPalubuOrders->removeElement($naPalubuOrder)) {
            $naPalubuOrder->removeSentEmail($this);
        }

        return $this;
    }
}
