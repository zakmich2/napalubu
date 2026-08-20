<?php

namespace App\Form;

use App\Entity\NaPalubuOrderPayment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NaPalubuOrderPaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Datum platby',
                'required' => true,
            ])
            ->add('prize', IntegerType::class, [
                'label' => 'Částka',
                'required' => true,
            ])
            ->add('variableSymbol', TextType::class, [
                'label' => 'Variabilní symbol',
                'required' => false
            ])
            ->add('savePayment', SubmitType::class, [
                'label' => 'Přidat platbu',
                'attr' => ['class' => 'btn btn-primary'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NaPalubuOrderPayment::class,
        ]);
    }
}
