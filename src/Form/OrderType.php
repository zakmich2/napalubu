<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class OrderType extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder
                // Jméno zákazníka
                ->add('firstName', TextType::class, [
                    'label' => 'Jméno',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte jméno',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Příjmení zákazníka
                ->add('lastName', TextType::class, [
                    'label' => 'Příjmení',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte příjmení',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Datum narozeni zákazníka
                ->add('birthDate', DateType::class, [
                    'label' => 'DATUM NAROZENÍ',
                    'widget' => 'single_text',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte datum narození',
                        'class' => 'form-control input-my',
                    ],
                ])

                // E-mail zákazníka
                ->add('email', EmailType::class, [
                    'label' => 'E-mail',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte e-mail',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Telefon zákazníka
                ->add('phone', TelType::class, [
                    'label' => 'Telefon',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte telefonní číslo',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Ulice a číslo
                ->add('street', TextType::class, [
                    'label' => 'Ulice a číslo',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte ulici a číslo',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Město
                ->add('city', TextType::class, [
                    'label' => 'Město',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte město',
                        'class' => 'form-control input-my',
                    ],
                ])

                // PSČ
                ->add('postalCode', TextType::class, [
                    'label' => 'PSČ',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte PSČ',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Země
                ->add('country', TextType::class, [
                    'label' => 'ZEMĚ',
                    'required' => true,
                    'attr' => [
                        'placeholder' => 'Zadejte zemi',
                        'class' => 'form-control input-my',
                    ],
                ])

                // Další poznámky k objednávce
                ->add('notes', TextareaType::class, [
                    'label' => 'VAŠE ZPRÁVA',
                    'required' => false,
                    'attr' => [
                        'placeholder' => 'Sem můžete napsat poznámky...',
                        'rows' => 5,
                        'class' => 'form-control textarea-my',
                    ],
                ])

                // Checkbox "Souhlasím s obchodními podmínkami"
                ->add('agreement', CheckboxType::class, [
                    'label' => false,
                    'required' => true,
                    'mapped' => false, // Nepotřebuješ jej mapovat na žádná data, pouze validace
                    'block_name' => '',
                    'constraints' => [
                        new Assert\IsTrue([
                            'message' => 'Musíte souhlasit s obchodními podmínkami.',
                                ]),
                    ],
                ])

                // Tlačítko pro odeslání formuláře
                ->add('submit', SubmitType::class, [
                    'label' => 'Objednat a zaplatit',
                    'attr' => [
                        'class' => 'btn-my btn-my-red lh-60',
                    ],
        ]);
    }

    public static function getFormOptionsData(?\App\Entity\NaPalubu_User $user) :array{
        $formOptions = array();
        if ($user) {
            $formOptions['data'] = [
                'firstName' => $user->getName(),
                'lastName' => $user->getSurname(),
                'email' => $user->getEmail(),
                'birthDate' => $user->getBirthdate(),
                'phone' => $user->getPhone(),
                'street' => $user->getAddress(),
                'city' => $user->getCity(),
                'postalCode' => $user->getPostalcode(),
                'country' => $user->getCountry()
            ];
        }
        return $formOptions;
    }
}
