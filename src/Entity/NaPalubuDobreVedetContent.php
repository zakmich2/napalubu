<?php

namespace App\Entity;

use App\Repository\NaPalubuDobreVedetContentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @ORM\Entity(repositoryClass=NaPalubuDobreVedetContentRepository::class)
 */
class NaPalubuDobreVedetContent extends \Symfony\Component\Form\AbstractType {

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
     * @ORM\Column(type="text")
     */
    private $Content;

    /**
     * @ORM\Column(type="integer")
     */
    private $Type;

    /**
     * @ORM\Column(type="integer")
     */
    private $OrderNum;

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

    public function getContent(): ?string {
        return $this->Content;
    }

    public function setContent(string $Content): self {
        $this->Content = $Content;

        return $this;
    }

    public function getType(): ?int {
        return $this->Type;
    }
    
    public function getTypeName(): ?string{
        return self::getChoiceName($this->getType());
    }

    public function setType(int $Type): self {
        $this->Type = $Type;

        return $this;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $choiceOptions = self::getTypeChoiceItems();
        $choiceOptions['label'] = 'Záložka';
        $builder
                ->add('Name', TextType::class, ['label' => 'Nadpis'])
                ->add('Content', TextareaType::class, ['required' => false])
                ->add('Type', ChoiceType::class, $choiceOptions)
                ->add('OrderNum', NumberType::class, ['label' => 'Pořadí zobrazení od shora'])
                ->add('save', SubmitType::class)
        ;
    }

    public static function getTypeChoiceItems() {
        return ['choices' => [
                self::getChoiceName(1) => 1,
                self::getChoiceName(2) => 2,
                self::getChoiceName(3) => 3]];
    }

    public static function getChoiceName($index): string {
        $names = array(1 => 'Před vyplutím', 2 => 'Během plavby', 3 => 'Závěr plavby');
        return $names[$index];
    }

    public function getOrderNum(): ?int
    {
        return $this->OrderNum;
    }

    public function setOrderNum(int $OrderNum): self
    {
        $this->OrderNum = $OrderNum;

        return $this;
    }
}
