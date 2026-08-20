<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/**
 * Description of ImageUploadFormType
 *
 * @author Dell
 */
class ImageUploadFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('images', FileType::class, [
                'label' => 'Vyberte obrázky',
                'multiple' => true, // Allow multiple files
                'mapped' => false, // Do not associate with entity property
                'attr' => ['accept' => 'image/*'],
                'required' => false
            ])
            ->add('titulka', FileType::class, [
                'label' => 'Titulní fotka',
                'mapped' => false, // Do not associate with entity property
                'attr' => ['accept' => 'image/*'],
                'required' => false
            ])
            ->add('submitImages', SubmitType::class, ['label' => 'Odeslat']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your default options here
        ]);
    }
}
