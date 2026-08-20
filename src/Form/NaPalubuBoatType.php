<?php

// src/Form/NaPalubuBoatType.php
namespace App\Form;

use App\Entity\NaPalubuBoat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class NaPalubuBoatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('Name', TextType::class, ['label' => 'Název'])
            ->add('Type', TextType::class, ['label' => 'Typ'])
            ->add('Description', TextType::class, ['label' => 'Popis'])
            // Přidat další pole podle potřeby
            ->add('save', SubmitType::class, ['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => NaPalubuBoat::class,
        ]);
    }
}
