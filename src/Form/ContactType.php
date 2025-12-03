<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Naam',
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mailadres',
            ])
            ->add('subject', TextType::class, [
                'label' => 'Onderwerp',
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Bericht',
                'attr' => ['rows' => 5],
            ])
            ->add('captcha', TextType::class, [
                'label' => 'Los deze som op: ' . $options['captcha_question'],
                'mapped' => false,
                'attr' => [
                    'autocomplete' => 'off',
                    'placeholder' => 'Antwoord',
                ],
                'help' => 'Deze vraag helpt ons spam te voorkomen.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'captcha_question' => '1 + 1',
        ]);
    }
}
