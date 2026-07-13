<?php

namespace App\Controller;

use App\Repository\ConfigurationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/about', name: 'about')]
    public function about(ConfigurationRepository $configurationRepository): Response
    {
        $about = $configurationRepository->findOneBy(
            ['name' => 'about']
        );

        return $this->render('home/about.html.twig', [
            'about' => $about
        ]);
    }
}
