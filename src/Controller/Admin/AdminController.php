<?php

namespace App\Controller\Admin;

use App\Entity\Configuration;
use App\Entity\Article;
use App\Form\ConfigurationType;
use App\Form\ArticleType;
use App\Repository\ConfigurationRepository;
use App\Repository\ArticleRepository;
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

    #[Route('/admin/test', name: 'admin_test')]
    public function test(): Response
    {
        return $this->render('admin/admin_test.html.twig', [
            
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

    #[Route('/admin/articles', name: 'admin_article_index')]
    public function adminArticle(ArticleRepository $articleRepository): Response
    {
        $articles = $articleRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/admin_articles.html.twig', [
            'articles' => $articles
        ]);
    }

    #[Route('/admin/article/new', name: 'admin_article_new')]
    public function newArticle(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article = new Article;

        $articleForm = $this->createForm(ArticleType::class, $article);
        $articleForm->handleRequest($request);

        if($articleForm->isSubmitted() && $articleForm->isValid()){
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('admin_article_index');
        }

        return $this->render('admin/admin_article_form.html.twig', [
            'articleForm' => $articleForm
        ]);
    }

    #[Route('/news/edit/{id}-{slug}', name: 'admin_article_edit')]
    public function articleEdit(Article $article, string $slug, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$article || $slug != $article->getSlug()) {
            throw $this->createNotFoundException('This article does not exist');
            return $this->redirectToRoute('admin_article_index');
        }

        $articleForm = $this->createForm(ArticleType::class, $article);
        $articleForm->handleRequest($request);

        if ($articleForm->isSubmitted() && $articleForm->isValid()) {
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('admin_article_index');
        }

        return $this->render('admin/admin_article_form.html.twig', [
            'articleForm' => $articleForm
        ]);
    }
}
