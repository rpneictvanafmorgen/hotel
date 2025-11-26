<?php

namespace App\Twig;

use App\Repository\PageRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class PagesMenuExtension extends AbstractExtension implements GlobalsInterface
{
    private PageRepository $pageRepository;

    public function __construct(PageRepository $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function getGlobals(): array
    {
        // Load all published pages that should appear in the menu
        $pages = $this->pageRepository->findForMenu();

        return [
            'global_pages' => $pages
        ];
    }
}
