<?php

namespace App\Controller;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Transport\TransportInterface;

class ContactController extends AbstractController
{
    // use mailtrap instead of the default mailer
    private $useMailtrap = true;

    #[Route('/contact', name: 'contact', methods: ['GET', 'POST'])]
    public function contact(
        Request $request,
        MailerInterface $mailer,
        TransportInterface $transport
    ): Response {
        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $email = (new Email())
                ->from('no-reply@void-stuff.com')
                ->to('admin@void-stuff.com')
                ->subject('Contactformulier: ' . $data['subject'])
                ->text(
                    "Naam: {$data['name']}\n" .
                    "E-mail: {$data['email']}\n\n" .
                    $data['message']
                );

                if($this->useMailtrap) {
                    $transport->send($email);

                }else {
                    $mailer->send($email);
                }

            

            $this->addFlash('success', 'Bedankt voor uw bericht! We nemen spoedig contact met u op.');

            return $this->redirectToRoute('contact');
        }

        return $this->render('contact/contact.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
