<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    #[Route('/post', name: 'app_post')]
    public function index(): Response
    {

        include(__DIR__. '/../../data/posts.php');
        $posts = json_decode($posts);

        return $this->render('post/index.html.twig', [
            'controller_name' => 'PostController',
            'posts' => $posts,
        ]);
    }

    #[Route('/post/{id}', name: 'app_post_show')]
    public function show(int $id): Response
    {

        include(__DIR__. '/../../data/posts.php');
        $posts = json_decode($posts);

        $post = null;
        foreach ($posts as $p) {
            if ($p->id === $id) {
                $post = $p;
                break;
            }
        }

        return $this->render('post/show.html.twig', [
            'controller_name' => 'PostController',
            'post' => $post,
        ]);
    }
}
