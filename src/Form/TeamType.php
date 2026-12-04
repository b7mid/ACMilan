<?php

namespace App\Form;

use App\Entity\Team;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TeamType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomEquipe', TextType::class, [
                'label' => 'Nom de l\'équipe',
                'attr' => ['class' => 'form-control', 'placeholder' => 'AC Milan'],
            ])
            ->add('logo', UrlType::class, [
                'label' => 'Adresse du logo (URL CDN)',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'https://upload.wikimedia.org/wikipedia/commons/d/d0/Logo_of_AC_Milan.svg',
                ],
            ])
            ->add('createdAt', DateType::class, [
                'label' => 'Date de création',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('pays', TextType::class, [
                'label' => 'Pays',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Italie'],
            ])
            ->add('stade', TextType::class, [
                'label' => 'Stade',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'San Siro'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Team::class]);
    }
}