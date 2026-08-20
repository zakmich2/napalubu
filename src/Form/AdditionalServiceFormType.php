<?php

namespace App\Form;

use App\Entity\NaPalubuAdditionalService;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class AdditionalServiceFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name', TextType::class, [
                'label' => 'Název služby',
                'property_path' => 'Name', // mapuje přímo na $Name
            ])
            ->add('Prize', IntegerType::class, [
                'label' => 'Cena',
                'property_path' => 'Prize',
            ])
            ->add('perDay', CheckboxType::class, [
                'label'    => 'Účtovat za den',
                'required' => false,
                'property_path' => 'perDay',
            ])
            ->add('photo', FileType::class, [
                'label' => 'Fotka služby',
                'mapped' => false,  // nebude se mapovat přímo na entitu
                'required' => false,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Uložit'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NaPalubuAdditionalService::class,
        ]);
    }
}
