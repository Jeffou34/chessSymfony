<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Game;
use App\Form\GameType;
use App\Repository\PlayerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PlayerRepository $playerRepository): Response
    {
        $currentUser = $this->getUser();

        // Load all players except current user (if any)
        $players = $playerRepository->createQueryBuilder('p')
            ->andWhere('p != :me')
            ->setParameter('me', $currentUser)
            ->orderBy('p.email', 'ASC')
            ->getQuery()
            ->getResult();

        $game = new Game();
        $form = $this->createForm(GameType::class, $game);

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'players' => $players,
            'form' => $form->createView(),
        ]);
    }
}
