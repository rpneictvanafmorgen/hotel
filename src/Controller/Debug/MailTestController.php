<?php

namespace App\Controller\Debug;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\HttpKernel\KernelInterface;

use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Mailtrap\Helper\ResponseHelper;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Mime\Address;

class MailTestController extends AbstractController
{
    #[Route('/debug/mail-test', name: 'mail_test', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        MailerInterface $mailer
    ): Response {

        $sent = false;
        $error = null;

        if ($request->isMethod('POST')) {
            $to = $request->request->get('to');
            $subject = $request->request->get('subject');
            $message = $request->request->get('message');

            try {
                $email = (new Email())
                    ->from('no-reply@void-stuff.com')
                    ->to($to)
                    ->subject($subject)
                    ->html(nl2br($message));

                $mailer->send($email);
                $sent = true;

            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        return $this->render('debug/mail_test.html.twig', [
            'sent' => $sent,
            'error' => $error,
        ]);
    }

    #[Route('/debug/mailtrap-test', name: 'mail_test', methods: ['GET', 'POST'])]
    public function mailtrap(
        Request $request,
        TransportInterface $transport
    ): Response {       

        $sent = false;
        $error = null;

        if ($request->isMethod('POST')) {
            $to = $request->request->get('to');
            $subject = $request->request->get('subject');
            $message = $request->request->get('message');

            try {
                $email = (new Email())
                    ->from('no-reply@void-stuff.com')
                    ->to($to)
                    ->subject($subject)
                    ->html(nl2br($message));

                $transport->send($email);
                $sent = true;

            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        return $this->render('debug/mail_test.html.twig', [
            'sent' => $sent,
            'error' => $error,
        ]);
    }
}
