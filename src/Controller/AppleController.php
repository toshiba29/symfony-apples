<?php

namespace App\Controller;

use App\Entity\Apples;
use App\Repository\ApplesRepository;
use App\Service\AppleService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class AppleController extends AbstractController
{
    #[Route('/apples', name: 'apples')]
    public function index(ApplesRepository $applesRepository, Request $request, PaginatorInterface $paginator)
    {
        $offset = max(0, $request->query->getInt('offset', 0));

        $pagination = $paginator->paginate(
            $applesRepository->findByFieldsQuery($request->query->all()),
            $request->query->getInt('page', 1),
            ApplesRepository::APPLES_PER_PAGE 
        );

        return $this->render('apples/index.html.twig', compact('pagination'));
    }

     #[Route('/apple/create', name: 'apple_create')]
     public function create(AppleService $appleService)
    {
        $appleService->create();

        return $this->redirect('/apples');
    }

    /**
     * Съесть яблоко
     * 
     * @param Request $request
     * @return array
     * 
     * @throws NotFoundHttpException
     */
    #[Route('/apple/eat/{id}', name: 'apple_eat')]
    public function eat(int $id, Apples $apple, Request $request, AppleService $service)
    {
        return $this->json(
            $service->eat($apple, $id, $request->request->get('eat_percent'))
        );
    }

    /**
     * Сорвать яблоко
     * 
     * @param Request $request
     * @return array
     */
    #[Route('/apple/pick/{id}', name: 'apple_pick')]
    public function pick(int $id, Apples $apple, Request $request, AppleService $service)
    {
        return $this->json($service->pick($apple, $id));
    }

    /**
     * Потрясти дерево
     * @return \yii\web\Response
     */
    #[Route('/apple/fall', name: 'apple_fall')]
    public function fall(ApplesRepository $applesRepository)
    {
        $applesRepository->fall();

        return $this->redirectToRoute('apples');
    }

     /**
      * Удалить испорченные яблоки
      * @return \yii\web\Response
      */
    #[Route('/apple/delete', name: 'apple_delete')]
    public function delete(ApplesRepository $applesRepository)
    {
        $applesRepository->deleteBed();

        return $this->redirectToRoute('apples');
    }
}
