<?php

namespace App\EntityListener;

use App\Entity\Post;
use Symfony\Component\String\Slugger\SluggerInterface;

class PostListener
{
    public function __construct(protected SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function preFlush(Post $post): void
    {
        $post->setSlug(strtolower($this->slugger->slug($post->getTitle())));
    }
}
