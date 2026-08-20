<?php

// src/Form/AdditionalServicesFormType.php

namespace App\Form;

use App\Entity\NaPalubuAdditionalService;
use App\Repository\NaPalubuAdditionalServiceRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class AdditionalServicesFormType extends AbstractType
{
    private $additionalServiceRepository;

    public function __construct(NaPalubuAdditionalServiceRepository $additionalServiceRepository)
    {
        $this->additionalServiceRepository = $additionalServiceRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('aditionallServices', EntityType::class, [
                'class' => NaPalubuAdditionalService::class,
                'query_builder' => function (NaPalubuAdditionalServiceRepository $er) {
                    return $er->createQueryBuilder('s')
                        ->orderBy('s.Name', 'ASC');
                },
                'choice_label' => function (NaPalubuAdditionalService $service) {
                    return '<img src="/' . $service->getPhoto() . '" alt="' . $service->getName() . '" style="width: 50px; height: 50px; vertical-align: middle; margin-right: 10px;"> ' . $service->getName();
                },
                'multiple' => true,
                'expanded' => true,
                'label' => 'Doplňkové služby',
                'required' => false,
                'label_html' => true,
            ])
            ->add('submitAddServices', SubmitType::class, ['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => \App\Entity\NaPalubuBoat::class,
        ]);
    }
}