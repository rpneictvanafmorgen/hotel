<?php

namespace App\Controller;

use App\Entity\Page;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PagePublicController extends AbstractController
{
    #[Route('/page/{slug}', name: 'page_public_show', methods: ['GET'])]
    public function show(string $slug, PageRepository $pageRepository): Response
    {
        $page = $pageRepository->findOneBy([
            'slug' => $slug,
            'isPublished' => true,
        ]);

        if (!$page) {
            throw $this->createNotFoundException('Pagina niet gevonden.');
        }

        return $this->render('page/public_show.html.twig', [
            'page' => $page,
        ]);
    }
}
