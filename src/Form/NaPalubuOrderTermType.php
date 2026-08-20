<?php

namespace App\Form;

use App\Entity\NaPalubuOrderTerm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class NaPalubuOrderTermType extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('dateFrom', DateType::class, ['label' => 'Začátek termínu', 'widget' => 'single_text'])
                ->add('dateTo', DateType::class, ['label' => 'Konec termínu', 'widget' => 'single_text'])
                ->add('description', TextType::class, ['label' => 'Název termínu'])
                ->add('prize', NumberType::class, ['label' => 'Cena'])
                //->add('isLastMinute', CheckboxType::class, ['label' => 'Last minute', 'required' => false, 'label_attr' => ['class' => 'checkbox-label']])
                ->add('submitTerm', SubmitType::class, ['label' => 'Uložit'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => NaPalubuOrderTerm::class,
        ]);
    }

}
