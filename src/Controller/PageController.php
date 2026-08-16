<?php

namespace App\Controller;

use App\Repository\ConfigurationRepository;
use App\Repository\IncotermRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PageController extends AbstractController
{
    #[Route('/test', name: 'test')]
    public function test(): Response
    {
        /* just a test page to keep the design issues by AI */
        return $this->render('page/test.html.twig', [
            
        ]);
    }

    #[Route('/about', name: 'about')]
    public function about(ConfigurationRepository $configurationRepository): Response
    {
        $about = $configurationRepository->findOneBy(
            ['name' => 'about']
        );

        return $this->render('page/about.html.twig', [
            'about' => $about
        ]);
    }

    #[Route('/incoterms', name: 'incoterms')]
    public function incoterm(IncotermRepository $incotermRepository): Response
    {
        $incoterms = $incotermRepository->findBy(
            []
        );

        return $this->render('page/incoterm.html.twig', [
            'incoterms' => $incoterms
        ]);
    }
}
