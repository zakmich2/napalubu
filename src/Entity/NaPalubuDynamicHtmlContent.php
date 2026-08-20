<?php

namespace App\Entity;

use App\Repository\NaPalubuDynamicHtmlContentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @ORM\Entity(repositoryClass=NaPalubuDynamicHtmlContentRepository::class)
 */
class NaPalubuDynamicHtmlContent extends \Symfony\Component\Form\AbstractType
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
    private $conName;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $htmlContent;

    /**
     * @ORM\Column(type="boolean")
     */
    private $showContent;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getConName(): ?string
    {
        return $this->conName;
    }

    public function setConName(string $conName): self
    {
        $this->conName = $conName;

        return $this;
    }

    public function getHtmlContent(): ?string
    {
        return $this->htmlContent;
    }

    public function setHtmlContent(?string $htmlContent): self
    {
        $this->htmlContent = $htmlContent;

        return $this;
    }

    public function isShowContent(): ?bool
    {
        return $this->showContent;
    }

    public function setShowContent(bool $showContent): self
    {
        $this->showContent = $showContent;

        return $this;
    }
    
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('conName', HiddenType::class)
            ->add('htmlContent', TextareaType::class, ['required' => false])
            ->add('showContent', CheckboxType::class, ['required' => false, 'label' => 'Zobrazovat obsah okna'])
            ->add('save', SubmitType::class)
        ;
    }
}
