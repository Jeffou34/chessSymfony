<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GameController extends AbstractController
{
    #[Route('/game', name: 'app_game')]
    public function board(): Response
    {
        // Position de départ basique avec clés correspondant aux fichiers SVG
        $board = [
            'a2' => 'white-pawn', 'b2' => 'white-pawn', 'c2' => 'white-pawn', 'd2' => 'white-pawn',
            'e2' => 'white-pawn', 'f2' => 'white-pawn', 'g2' => 'white-pawn', 'h2' => 'white-pawn',
            'a7' => 'black-pawn', 'b7' => 'black-pawn', 'c7' => 'black-pawn', 'd7' => 'black-pawn',
            'e7' => 'black-pawn', 'f7' => 'black-pawn', 'g7' => 'black-pawn', 'h7' => 'black-pawn',

            'a1' => 'white-rook', 'b1' => 'white-knight', 'c1' => 'white-bishop', 'd1' => 'white-queen',
            'e1' => 'white-king', 'f1' => 'white-bishop', 'g1' => 'white-knight', 'h1' => 'white-rook',

            'a8' => 'black-rook', 'b8' => 'black-knight', 'c8' => 'black-bishop', 'd8' => 'black-queen',
            'e8' => 'black-king', 'f8' => 'black-bishop', 'g8' => 'black-knight', 'h8' => 'black-rook',
        ];

        return $this->render('game/board.html.twig', [
            'board' => $board,
        ]);
    }
}
