<?php

namespace App\Form;

use App\Entity\Page;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titel',
            ])
            ->add('slug', TextType::class, [
                'label' => 'Slug (URL-deel)',
                'help' => 'Bijv. "over-ons" of "contact". Uniek, geen spaties.',
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Inhoud',
                'required' => false, // <— belangrijk: geen HTML5 "required" meer
                'attr' => [
                    'rows' => 10,
                    'class' => 'form-control wysiwyg',
                ],
            ])
            ->add('isPublished', CheckboxType::class, [
                'label' => 'Gepubliceerd',
                'required' => false,
            ])
            ->add('showInMenu', CheckboxType::class, [
                'label' => 'Tonen in menu',
                'required' => false,
            ])
            ->add('position', IntegerType::class, [
                'label' => 'Menu volgorde',
                'required' => false,
                'attr' => ['placeholder' => 'Bijv. 1, 2, 3 ...'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Page::class,
        ]);
    }
}
