<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Player;
use App\Form\GameType;
use App\Service\GameManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CreateGameController extends AbstractController
{
    #[Route('/game/create', name: 'app_game_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, GameManager $gameManager): Response
    {
        // Require authenticated user
        /** @var Player $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $game = new Game();
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addFlash('error', 'Formulaire invalide.');

            return $this->redirectToRoute('app_home');
        }

        // Ensure players are valid and not the same
        $whitePlayer = $game->getWhitePlayer();
        $blackPlayer = $game->getBlackPlayer();

        if ($whitePlayer && $blackPlayer && $whitePlayer === $blackPlayer) {
            $this->addFlash('error', 'Les deux joueurs doivent être différents.');

            return $this->redirectToRoute('app_home');
        }

        // If the current user is not one of the selected players, set them as white by default
        if ($whitePlayer !== $user && $blackPlayer !== $user) {
            $game->setWhitePlayer($user);
        }

        $em->persist($game);
        $em->flush();

        return $this->redirectToRoute('app_game', ['id' => $game->getId()]);
    }
}
