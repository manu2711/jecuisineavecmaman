<?php

namespace App\EntityListener;

use App\Entity\Article;
use Symfony\Component\String\Slugger\SluggerInterface;

class ArticleListener
{
    public function __construct(protected SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function preFlush(Article $article): void
    {
        $article->setSlug(strtolower($this->slugger->slug($article->getTitle())));
    }
}
