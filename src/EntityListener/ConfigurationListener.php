<?php

namespace App\EntityListener;

use App\Entity\Configuration;
use Symfony\Component\String\Slugger\SluggerInterface;

class ConfigurationListener
{
    public function __construct(protected SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function preFlush(Configuration $configuration): void
    {
        $configuration->setSlug(strtolower($this->slugger->slug($configuration->getName())));
    }
}
