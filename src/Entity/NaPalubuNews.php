<?php

namespace App\Entity;

use App\Repository\NaPalubuNewsRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @ORM\Entity(repositoryClass=NaPalubuNewsRepository::class)
 */
class NaPalubuNews extends \Symfony\Component\Form\AbstractType {

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Title;

    /**
     * @ORM\Column(type="text")
     */
    private $Content;

    /**
     * @ORM\Column(type="datetime")
     */
    private $DateCreation;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $ImagePath;

    public function getId(): ?int {
        return $this->id;
    }

    public function getTitle(): ?string {
        return $this->Title;
    }

    public function setTitle(string $Title): self {
        $this->Title = $Title;

        return $this;
    }

    public function getContent(): ?string {
        return $this->Content;
    }

    public function setContent(string $Content): self {
        $this->Content = $Content;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface {
        return $this->DateCreation;
    }

    public function setDateCreation(\DateTimeInterface $DateCreation): self {
        $this->DateCreation = $DateCreation;

        return $this;
    }

    public function getImagePath(): ?string {
        return $this->ImagePath;
    }

    public function setImagePath(string $ImagePath): self {
        $this->ImagePath = $ImagePath;

        return $this;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $fileOptions = ['label' => 'Titulní obrázek', 'mapped' => false];
        $builder
                ->add('Title', TextType::class, ['label' => 'Nadpis'])
                ->add('Content', TextareaType::class, ['required' => false])
                
                ->add('save', SubmitType::class)
        ;
        if ($options['edit_mode']) {
            $builder->add('DateCreation', DateType::class, ['label' => 'Datum', 'widget' => 'single_text',]);
            $fileOptions['required'] = false;
        }
        $builder->add('ImagePath', FileType::class, $fileOptions);
    }
    
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => NaPalubuNews::class,
            'edit_mode' => false, // Přidání vlastní možnosti pro určení režimu
        ]);
    }
}
