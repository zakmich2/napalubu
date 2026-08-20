<?php

namespace App\Entity;

use App\Repository\NaPalubuBoatEquipmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

/**
 * @ORM\Entity(repositoryClass=NaPalubuBoatEquipmentRepository::class)
 */
class NaPalubuBoatEquipment extends \Symfony\Component\Form\AbstractType {

    public const TYPE_BOAT_EQUIPMENT = 1;
    public const TYPE_KITCHEN_EQUIPMENT = 2;
    public const TYPE_DESCRIPTION = 3;
    public const TYPE_TECHNICAL_SPECIFICATION = 4;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="integer")
     */
    private $type;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $EquipmentItem;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $EquipmentName;

    public function getId(): ?int {
        return $this->id;
    }

    public function getType(): ?int {
        return $this->type;
    }

    public function setType(int $type): self {
        $this->type = $type;

        return $this;
    }

    public function getEquipmentItem(): ?string {
        return $this->EquipmentItem;
    }

    public function setEquipmentItem(string $EquipmentItem): self {
        $this->EquipmentItem = $EquipmentItem;

        return $this;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('EquipmentItem', TextType::class, ['required' => true, 'label' => 'Vybavení'])
                ->add('type', HiddenType::class, [
                    'data' => $options['type'],
                ])
        ;
        $builder->add('save' . $options['type'], SubmitType::class, ['label' => 'Uložit']);
        if ($options['type'] == self::TYPE_TECHNICAL_SPECIFICATION) {
            $builder->add('EquipmentName', TextType::class, ['required' => true, 'label' => 'Název']);
        }
    }

    public function configureOptions(OptionsResolver $resolver) {
        $resolver->setDefaults([
            'data_class' => NaPalubuBoatEquipment::class,
            'type' => self::TYPE_BOAT_EQUIPMENT
        ]);
    }

    public function getEquipmentName(): ?string {
        return $this->EquipmentName;
    }

    public function setEquipmentName(string $EquipmentName): self {
        $this->EquipmentName = $EquipmentName;

        return $this;
    }

}
