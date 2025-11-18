<?php
namespace App\Form;

use App\Entity\Room;
use Symfony\Component\Form\AbstractType;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\String\Slugger\SluggerInterface;


final class RoomType extends AbstractType
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'attr' => ['autofocus' => true],
                'label' => 'naam',
            ])

            ->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
                /** @var Room $room */
                $room = $event->getData();
                if (null === $post->getSlug() && null !== $room->getName()) {
                    $post->setSlug($this->slugger->slug($post->getName())->lower());
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Room::class,
        ]);
    }
}
