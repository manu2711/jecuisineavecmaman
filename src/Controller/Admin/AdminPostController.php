<?php

namespace App\Controller\Admin;


use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminPostController extends AbstractController
{
    #[Route('/admin/posts', name: 'admin_post_index')]
    public function adminPost(PostRepository $postRepository): Response
    {
        $posts = $postRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/admin_posts.html.twig', [
            'posts' => $posts
        ]);
    }

    #[Route('/admin/post/new', name: 'admin_post_new')]
    public function newPost(Request $request, EntityManagerInterface $entityManager): Response
    {
        $post = new Post;

        $postForm = $this->createForm(PostType::class, $post);
        $postForm->handleRequest($request);

        if($postForm->isSubmitted() && $postForm->isValid()){
            $entityManager->persist($post);
            $entityManager->flush();

            return $this->redirectToRoute('admin_post_index');
        }

        return $this->render('admin/admin_post_form.html.twig', [
            'postForm' => $postForm
        ]);
    }

    #[Route('/post/edit/{id}-{slug}', name: 'admin_post_edit')]
    public function postEdit(Post $post, string $slug, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$post || $slug != $post->getSlug()) {
            throw $this->createNotFoundException('This Post does not exist');
            return $this->redirectToRoute('admin_article_index');
        }

        $postForm = $this->createForm(PostType::class, $post);
        $postForm->handleRequest($request);

        if ($postForm->isSubmitted() && $postForm->isValid()) {
            $entityManager->persist($post);
            $entityManager->flush();

            return $this->redirectToRoute('admin_post_index');
        }

        return $this->render('admin/admin_post_form.html.twig', [
            'postForm' => $postForm
        ]);
    }
}
