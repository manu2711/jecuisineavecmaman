<?php

namespace App\EntityListener;

use App\Entity\Recipe;
use Symfony\Component\String\Slugger\SluggerInterface;

class RecipeListener
{
    public function __construct(protected SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function preFlush(Recipe $recipe): void
    {
        $recipe->setSlug(strtolower($this->slugger->slug($recipe->getTitle())));
    }
}
