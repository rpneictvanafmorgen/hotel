<?php

namespace App\Form;

use App\Entity\UserRoom;
use App\Entity\User;
use App\Entity\Room;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserRoomType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
                'label' => 'Gebruiker',
            ])
            ->add('room', EntityType::class, [
                'class' => Room::class,
                'choice_label' => 'name',
                'label' => 'Kamer',
            ])
            ->add('startAt', DateTimeType::class, [
                'widget' => 'single_text',
                'label'  => 'Aankomst (datum en tijd)',
            ])
            ->add('endAt', DateTimeType::class, [
                'widget' => 'single_text',
                'label'  => 'Vertrek (datum en tijd)',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => UserRoom::class,
        ]);
    }
}
