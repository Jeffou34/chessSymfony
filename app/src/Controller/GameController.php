<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Game;
use App\Service\ChessManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GameController extends AbstractController
{
    #[Route('/game/{id}', name: 'app_game')]
    public function board(Game $game): Response
    {
        return $this->render('game/index.html.twig', [
            'game' => $game,
        ]);
    }

    #[Route('/game/{id}/move', name: 'app_game_move', methods: ['POST'])]
    public function move(Game $game, Request $request, ChessManager $chessManager, EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        // supports JSON body or form-encoded
        $data = \json_decode($request->getContent(), true);
        if (!$data || !\is_array($data)
        ) {
            $data = $request->request->all();
        }

        $from = $data['from'] ?? null;
        $to = $data['to'] ?? null;
        $token = $data['_token'] ?? $request->headers->get('X-CSRF-TOKEN');

        if (!$this->isCsrfTokenValid('move', $token)) {
            return new JsonResponse(['success' => false, 'error' => 'Invalid CSRF token'], 400);
        }

        if (!$from || !$to) {
            return new JsonResponse(['success' => false, 'error' => 'Missing parameters'], 400);
        }

        $chessManager->setEntityManager($em);
        $err = $chessManager->moveBySquares($game, $from, $to);
        if ($err) {
            return new JsonResponse(['success' => false, 'error' => $err], 400);
        }

        return new JsonResponse(['success' => true, 'board' => $game->getBoard()]);
    }
}
