<?php

namespace App\Controller;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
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

        $session = $request->getSession();

        // ------------------------------
        // Generate captcha if missing
        // ------------------------------
        if (
            !$session->has('contact_captcha_question') ||
            !$session->has('contact_captcha_answer')
        ) {
            $a = random_int(1, 9);
            $b = random_int(1, 9);

            $session->set('contact_captcha_question', sprintf('%d + %d', $a, $b));
            $session->set('contact_captcha_answer', $a + $b);
        }

        $captchaQuestion = $session->get('contact_captcha_question');

        // ------------------------------
        // Create form WITH captcha question
        // ------------------------------
        $form = $this->createForm(ContactType::class, null, [
            'captcha_question' => $captchaQuestion,
        ]);

        $form->handleRequest($request);

        // ------------------------------
        // CAPTCHA VALIDATION
        // ------------------------------
        if ($form->isSubmitted()) {
            $given = trim((string) $form->get('captcha')->getData());
            $expected = (string) $session->get('contact_captcha_answer');

            if ($given === '' || $given !== $expected) {
                $form->get('captcha')->addError(new FormError('De beveiligingsvraag is onjuist.'));
            }
        }

        // ------------------------------
        // If valid, send email
        // ------------------------------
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

            if ($this->useMailtrap) {
                $transport->send($email);
            } else {
                $mailer->send($email);
            }

            // Regenerate captcha for next visit
            $session->remove('contact_captcha_question');
            $session->remove('contact_captcha_answer');

            $this->addFlash('success', 'Bedankt voor uw bericht! We nemen spoedig contact met u op.');

            return $this->redirectToRoute('contact');
        }

        return $this->render('contact/contact.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}