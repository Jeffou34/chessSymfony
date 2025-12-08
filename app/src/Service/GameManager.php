<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Game;
use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;

class GameManager
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function createGame(string $color, Player $player, Player $opponent): Game
    {
        $game = new Game();
        $game->setWhitePlayer('white' === $color ? $player : $opponent);
        $game->setBlackPlayer('white' === $color ? $opponent : $player);
        $this->em->persist($game);
        $this->em->flush();

        return $game;
    }
}
