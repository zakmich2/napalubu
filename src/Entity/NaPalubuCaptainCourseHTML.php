<?php

namespace App\Entity;

use App\Repository\NaPalubuCaptainCourseHTMLRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/**
 * @ORM\Entity(repositoryClass=NaPalubuCaptainCourseHTMLRepository::class)
 */
class NaPalubuCaptainCourseHTML extends \Symfony\Component\Form\AbstractType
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
    private $title;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $prizeFrom;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $harbour;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $licence;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $photo;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $url;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getPrizeFrom(): ?string
    {
        return $this->prizeFrom;
    }

    public function setPrizeFrom(string $prizeFrom): self
    {
        $this->prizeFrom = $prizeFrom;

        return $this;
    }

    public function getHarbour(): ?string
    {
        return $this->harbour;
    }

    public function setHarbour(string $harbour): self
    {
        $this->harbour = $harbour;

        return $this;
    }

    public function getLicence(): ?string
    {
        return $this->licence;
    }

    public function setLicence(string $licence): self
    {
        $this->licence = $licence;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): self
    {
        $this->photo = $photo;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }
    
     public function buildForm(FormBuilderInterface $builder, array $options)
    {
         $fileOptions = ['label' => 'Fotka', 'mapped' => false];
         if ($options['edit_mode']) {
             $fileOptions['required'] = false;
         }
        $builder
            ->add('Title', TextType::class, ['label' => 'Název'])
            ->add('Harbour', TextType::class, ['label' => 'Přístav'])
            ->add('Licence', TextType::class, ['label' => 'Typ licence'])
            ->add('PrizeFrom', TextType::class, ['label' => 'Cena od'])
            ->add('Url', TextType::class, ['label' => 'Odkaz'])
            ->add('Photo', FileType::class, $fileOptions)
            // Přidat další pole podle potřeby
            ->add('save', SubmitType::class, ['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => NaPalubuCaptainCourseHTML::class,
            'edit_mode' => false,
        ]);
    }
}
