<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Filesystem\Filesystem;

class IndexController extends AbstractController
{
    #[Route('/', name: 'api_index', defaults: ['title' => 'hello'], methods: 'GET')]
    public function index(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $v = 1;

        dd($request->attributes->get('title'));

        return $this->render([
            'message' => 'Welcome to your new public API! Hello',
        ]);
    }
}

