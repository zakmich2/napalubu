<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordFormType extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
                ->add('plainPassword', RepeatedType::class, [
                    'type' => PasswordType::class,
                    'first_options' => [
                        'attr' => ['autocomplete' => 'new-password',
                            'class' => 'form-control input-my',
                            'id' => 'password',],
                        'constraints' => [
                            new NotBlank([
                                'message' => 'Prosíme zadejte heslo',
                                    ]),
                            new Length([
                                'min' => 6,
                                'minMessage' => 'Vaše heslo musí být minimálně {{ limit }} znaků',
                                // max length allowed by Symfony for security reasons
                                'max' => 4096,
                                    ]),
                        ],
                        'label' => 'Nové heslo',
                    ],
                    'second_options' => [
                        'attr' => ['autocomplete' => 'new-password',
                            'class' => 'form-control input-my',
                            'id' => 'password_confirm',],
                        'label' => 'Heslo znovu',
                    ],
                    'invalid_message' => 'Hesla musí být stejná.',
                    // Instead of being set onto the object directly,
                    // this is read and encoded in the controller
                    'mapped' => false,
                ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([]);
    }

}
