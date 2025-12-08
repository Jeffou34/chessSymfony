<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
#[ORM\Table(name: 'game')]
class Game
{
    public const DEFAULT_BOARD = [
        'a2' => 'white-pawn', 'b2' => 'white-pawn', 'c2' => 'white-pawn', 'd2' => 'white-pawn',
        'e2' => 'white-pawn', 'f2' => 'white-pawn', 'g2' => 'white-pawn', 'h2' => 'white-pawn',
        'a7' => 'black-pawn', 'b7' => 'black-pawn', 'c7' => 'black-pawn', 'd7' => 'black-pawn',
        'e7' => 'black-pawn', 'f7' => 'black-pawn', 'g7' => 'black-pawn', 'h7' => 'black-pawn',
        'a1' => 'white-rook', 'b1' => 'white-knight', 'c1' => 'white-bishop', 'd1' => 'white-queen',
        'e1' => 'white-king', 'f1' => 'white-bishop', 'g1' => 'white-knight', 'h1' => 'white-rook',
        'a8' => 'black-rook', 'b8' => 'black-knight', 'c8' => 'black-bishop', 'd8' => 'black-queen',
        'e8' => 'black-king', 'f8' => 'black-bishop', 'g8' => 'black-knight', 'h8' => 'black-rook',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Player::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Player $whitePlayer = null;

    #[ORM\ManyToOne(targetEntity: Player::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Player $blackPlayer = null;

    /**
     * Array or associative representation of the board (e.g. square => piece-key).
     */
    #[ORM\Column(type: 'json')]
    private ?array $board;

    /**
     * History of moves. Stored as JSON array of move strings or objects.
     */
    #[ORM\Column(type: 'json')]
    private ?array $history;

    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    #[ORM\Column(type: 'boolean')]
    private bool $isWhiteTurn = true;

    public function __construct()
    {
        $this->board = self::DEFAULT_BOARD;
        $this->history = [];
        $this->isActive = true;
        $this->isWhiteTurn = true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWhitePlayer(): ?Player
    {
        return $this->whitePlayer;
    }

    public function setWhitePlayer(?Player $whitePlayer): self
    {
        $this->whitePlayer = $whitePlayer;

        return $this;
    }

    public function getBlackPlayer(): ?Player
    {
        return $this->blackPlayer;
    }

    public function setBlackPlayer(?Player $blackPlayer): self
    {
        $this->blackPlayer = $blackPlayer;

        return $this;
    }

    public function getBoard(): ?array
    {
        return $this->board;
    }

    public function setBoard(?array $board): self
    {
        $this->board = $board;

        return $this;
    }

    public function getHistory(): ?array
    {
        return $this->history;
    }

    public function setHistory(?array $history): self
    {
        $this->history = $history;

        return $this;
    }

    public function addHistoryEntry(array|string $entry): self
    {
        $this->history ??= [];
        $this->history[] = $entry;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function isWhiteTurn(): bool
    {
        return $this->isWhiteTurn;
    }

    public function setIsWhiteTurn(bool $isWhiteTurn): self
    {
        $this->isWhiteTurn = $isWhiteTurn;

        return $this;
    }
}
