<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Game;
use App\Entity\Player;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('whitePlayer', EntityType::class, [
                'class' => Player::class,
                'choice_label' => 'email',
                'placeholder' => 'Choisir un joueur blanc',
                'required' => false,
            ])
            ->add('blackPlayer', EntityType::class, [
                'class' => Player::class,
                'choice_label' => 'email',
                'placeholder' => 'Choisir un joueur noir',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Game::class,
        ]);
    }
}
