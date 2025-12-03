<?php

namespace App\Form;

use App\Entity\Room;
use App\Entity\RoomType as RoomTypeEntity;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RoomType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('price')
            ->add('roomType', EntityType::class, [
                'class' => RoomTypeEntity::class,
                'choice_label' => 'name',
                'placeholder' => 'Kies een kamertype',
                'required' => false,
                'label' => 'Kamertype',
            ])
            ->add('images', CollectionType::class, [
                'entry_type' => RoomImageType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'required' => false,
                'prototype' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Room::class,
        ]);
    }
}
