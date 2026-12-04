<?php

namespace App\Form;

use App\Entity\Joueur;
use App\Entity\Team;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JoueurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomJoueur', TextType::class, [
                'label' => 'Nom du joueur',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Rafael Leão'],
            ])
            ->add('numeroMaillot', IntegerType::class, [
                'label' => 'Numéro de maillot',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => '10'],
            ])
            ->add('poste', ChoiceType::class, [
                'label' => 'Poste',
                'choices' => [
                    'Gardien' => 'Gardien',
                    'Défenseur' => 'Défenseur',
                    'Milieu' => 'Milieu',
                    'Attaquant' => 'Attaquant',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('nationalite', TextType::class, [
                'label' => 'Nationalité',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Portugal'],
            ])
            ->add('salaire', NumberType::class, [
                'label' => 'Salaire (€)',
                'scale' => 2,
                'attr' => ['class' => 'form-control', 'placeholder' => '5000000.00'],
            ])
            ->add('team', EntityType::class, [
                'class' => Team::class,
                'choice_label' => 'nomEquipe',
                'label' => 'Équipe',
                'attr' => ['class' => 'form-select'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Joueur::class]);
    }
}