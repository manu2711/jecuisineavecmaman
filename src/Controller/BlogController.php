<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'blog_index')]
    public function blog_index(PostRepository $postRepository): Response
    {
        $posts = $postRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('blog/blog_index.html.twig', [
            'posts' => $posts,
        ]);
    }

    #[Route('/blog/{id}-{slug}', name: 'blog_show')]
    public function bloghow(Post $post, string $slug): Response
    {
         if (!$post || $slug != $post->getSlug()) {
            throw $this->createNotFoundException('This Post does not exist');
        }

        return $this->render('blog/blog_show.html.twig', [
            'post' => $post
        ]);
    }
}
