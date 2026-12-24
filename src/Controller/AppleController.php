<?php

namespace App\Controller;

use App\Entity\Apples;
use App\Repository\ApplesRepository;
use App\Service\AppleService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AppleController extends AbstractController
{
    #[Route('/apples', name: 'apples')]
    public function index(ApplesRepository $applesRepository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $applesRepository->findByFieldsQuery($request->query->all()),
            $request->query->getInt('page', 1),
            ApplesRepository::APPLES_PER_PAGE 
        );

        return $this->render('apples/index.html.twig', compact('pagination'));
    }

     #[Route('/apple/create', name: 'apple_create')]
    public function create(AppleService $appleService): RedirectResponse
    {
        $appleService->create();

        return $this->redirect('/apples');
    }

    #[Route('/apple/eat/{id}', name: 'apple_eat')]
    public function eat(int $id, Apples $apple, Request $request, AppleService $service): JsonResponse
    {
        return $this->json(
            $service->eat($apple, $id, $request->request->get('eat_percent'))
        );
    }

    #[Route('/apple/pick/{id}', name: 'apple_pick')]
    public function pick(int $id, Apples $apple, AppleService $service): JsonResponse
    {
        return $this->json($service->pick($apple, $id));
    }

    #[Route('/apple/fall', name: 'apple_fall')]
    public function fall(ApplesRepository $applesRepository): RedirectResponse
    {
        $applesRepository->fall();

        return $this->redirectToRoute('apples');
    }

    #[Route('/apple/delete', name: 'apple_delete')]
    public function delete(ApplesRepository $applesRepository): RedirectResponse
    {
        $applesRepository->deleteBed();

        return $this->redirectToRoute('apples');
    }
}
