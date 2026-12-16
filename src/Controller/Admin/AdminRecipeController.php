<?php

namespace App\Controller\Admin;


use App\Entity\Recipe;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminRecipeController extends AbstractController
{
    #[Route('/admin/recipes', name: 'admin_recipe_index')]
    public function adminPost(RecipeRepository $recipeRepository): Response
    {
        $recipes = $recipeRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/admin_recipes.html.twig', [
            'recipes' => $recipes
        ]);
    }

    #[Route('/admin/recipe/new', name: 'admin_recipe_new')]
    public function newRecipe(Request $request, EntityManagerInterface $entityManager): Response
    {
        $recipe = new Recipe;

        $recipeForm = $this->createForm(RecipeType::class, $recipe);
        $recipeForm->handleRequest($request);

        if($recipeForm->isSubmitted() && $recipeForm->isValid()){
            $entityManager->persist($recipe);
            $entityManager->flush();

            return $this->redirectToRoute('admin_recipe_index');
        }

        return $this->render('admin/admin_recipe_form.html.twig', [
            'recipeForm' => $recipeForm
        ]);
    }

    #[Route('/recipe/edit/{id}-{slug}', name: 'admin_recipe_edit')]
    public function editRecipet(Recipe $recipe, string $slug, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$recipe || $slug != $recipe->getSlug()) {
            throw $this->createNotFoundException('This Recipe does not exist');
        }

        $recipeForm = $this->createForm(RecipeType::class, $recipe);
        $recipeForm->handleRequest($request);

        if ($recipeForm->isSubmitted() && $recipeForm->isValid()) {
            $entityManager->persist($recipe);
            $entityManager->flush();

            return $this->redirectToRoute('admin_recipe_index');
        }

        return $this->render('admin/admin_recipe_form.html.twig', [
            'recipeForm' => $recipeForm
        ]);
    }
}
