<?php

namespace App\Controller;

use App\Entity\Article;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/news', name: 'news')]
    public function index(): Response
    {
        return $this->render('news/news_index.html.twig', [
            
        ]);
    }

    #[Route('/news/{id}-{slug}', name: 'article_show')]
    public function newsShow(Article $article, string $slug): Response
    {
         if (!$article || $slug != $article->getSlug()) {
            // throw $this->createNotFoundException('This article does not exist');
            throw $this->createNotFoundException();
        }

        return $this->render('news/news_show.html.twig', [
            'article' => $article
        ]);
    }
}
