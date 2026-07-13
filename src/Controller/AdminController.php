<?php

namespace App\Controller;

use App\Entity\Configuration;
use App\Form\ConfigurationType;
use App\Repository\ConfigurationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    public function index(): Response
    {
        return $this->render('admin/admin_index.html.twig', [
            
        ]);
    }

    #[Route('/admin/configuration', name: 'admin_configuration')]
    public function adminConfiguration(ConfigurationRepository $configurationRepository): Response
    {
        $configurations = $configurationRepository->findBy([], ['name' => 'DESC']);

        return $this->render('admin/admin_configuration.html.twig', [
            'configurations' => $configurations
        ]);
    }

    #[Route('/admin/configuration/new', name: 'admin_configuration_new')]
    public function newConfig(Request $request, EntityManagerInterface $entityManager): Response
    {
        $config = new Configuration;

        $configForm = $this->createForm(ConfigurationType::class, $config);
        $configForm->handleRequest($request);

        if($configForm->isSubmitted() && $configForm->isValid()){
            $entityManager->persist($config);
            $entityManager->flush();

            return $this->redirectToRoute('admin_configuration');
        }

        return $this->render('admin/admin_configuration_form.html.twig', [
            'configForm' => $configForm
        ]);
    }
}
