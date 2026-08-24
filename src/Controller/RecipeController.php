<?php

namespace App\Controller;

use App\Entity\Recipe;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RecipeController extends AbstractController
{
    #[Route('/recipe', name: 'recipe')]
    public function index(): Response
    {
        return $this->render('recipe/recipe_index.html.twig', [
            
        ]);
    }

    #[Route('/recipe/{id}-{slug}', name: 'recipe_show')]
    public function newsShow(Recipe $recipe, string $slug): Response
    {
         if (!$recipe || $slug != $recipe->getSlug()) {
            // throw $this->createNotFoundException('This article does not exist');
            throw $this->createNotFoundException();
        }

        return $this->render('recipe/recipe_show.html.twig', [
            'recipe' => $recipe
        ]);
    }
}
