<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Game;
use Doctrine\ORM\EntityManagerInterface;

class ChessManager
{
    private ?EntityManagerInterface $em = null;

    public function setEntityManager(EntityManagerInterface $em): void
    {
        $this->em = $em;
    }

    private function squareToIndices(string $square): array
    {
        $file = \ord(\strtolower($square[0])) - \ord('a');
        $rank = (int) $square[1];
        $row = 8 - $rank;

        return [$row, $file];
    }

    private function mapBoardToMatrix(array $map): array
    {
        $matrix = \array_fill(0, 8, \array_fill(0, 8, ''));
        $nameToChar = [
            'pawn' => 'p',
            'rook' => 'r',
            'knight' => 'n',
            'bishop' => 'b',
            'queen' => 'q',
            'king' => 'k',
        ];

        foreach ($map as $square => $name) {
            if (!$name) {
                continue;
            }
            [$color, $type] = \explode('-', $name, 2) + [null, null];
            if (!$type || !isset($nameToChar[$type])) {
                continue;
            }
            $char = $nameToChar[$type];
            if ('white' === $color) {
                $char = \strtoupper($char);
            }
            [$r, $c] = $this->squareToIndices($square);
            $matrix[$r][$c] = $char;
        }

        return $matrix;
    }

    private function matrixToMap(array $matrix): array
    {
        $map = [];
        $charToName = [
            'p' => 'pawn',
            'r' => 'rook',
            'n' => 'knight',
            'b' => 'bishop',
            'q' => 'queen',
            'k' => 'king',
        ];

        for ($r = 0; $r < 8; ++$r) {
            for ($c = 0; $c < 8; ++$c) {
                $file = \chr(\ord('a') + $c);
                $rank = 8 - $r;
                $square = $file.$rank;
                $cell = $matrix[$r][$c] ?? '';
                if ('' === $cell || null === $cell) {
                    continue;
                }
                $isWhite = \ctype_upper($cell);
                $lower = \strtolower($cell);
                $type = $charToName[$lower] ?? null;
                if (!$type) {
                    continue;
                }
                $map[$square] = ($isWhite ? 'white-' : 'black-').$type;
            }
        }

        return $map;
    }

    /**
     * Move using algebraic squares like 'e2' -> 'e4'.
     * Returns null on success or an error string.
     */
    public function moveBySquares(Game $game, string $fromSquare, string $toSquare): ?string
    {
        $map = $game->getBoard() ?? [];
        $matrix = $this->mapBoardToMatrix($map);

        [$fromRow, $fromCol] = $this->squareToIndices($fromSquare);
        [$toRow, $toCol] = $this->squareToIndices($toSquare);

        $piece = $matrix[$fromRow][$fromCol] ?? '';
        if ('' === $piece) {
            return 'Aucune pièce à déplacer.';
        }
        $isWhite = \ctype_upper($piece);
        if ($game->isWhiteTurn() && !$isWhite) {
            return 'C\'est au tour des blancs.';
        }
        if (!$game->isWhiteTurn() && $isWhite) {
            return 'C\'est au tour des noirs.';
        }
        if (!$this->isMoveLegal($matrix, $fromRow, $fromCol, $toRow, $toCol)) {
            return 'Coup illégal pour cette pièce.';
        }

        $tmp = $matrix;
        $tmp[$toRow][$toCol] = $tmp[$fromRow][$fromCol];
        $tmp[$fromRow][$fromCol] = '';
        if ($this->isKingInCheck($tmp, $isWhite)) {
            return 'Vous ne pouvez pas laisser votre roi en échec.';
        }

        $matrix = $tmp;
        $map = $this->matrixToMap($matrix);
        $game->setBoard($map);

        $fen = $this->boardToFen($matrix, !$game->isWhiteTurn());
        if (\method_exists($game, 'addHistoryEntry')) {
            $game->addHistoryEntry($fen);
        }

        $game->setIsWhiteTurn(!$game->isWhiteTurn());

        if ($this->em) {
            $this->em->persist($game);
            $this->em->flush();
        }

        return null;
    }

    public function isMoveLegal(array $board, int $fromRow, int $fromCol, int $toRow, int $toCol): bool
    {
        $piece = $board[$fromRow][$fromCol];
        if (!$piece) {
            return false;
        }
        $target = $board[$toRow][$toCol];
        $dr = $toRow - $fromRow;
        $dc = $toCol - $fromCol;
        $absDr = \abs($dr);
        $absDc = \abs($dc);
        $isWhite = \ctype_upper($piece);
        $piece = \strtoupper($piece);

        // Empêcher de prendre une pièce de la même couleur
        if ($target && (\ctype_upper($target) === \ctype_upper($board[$fromRow][$fromCol]))) {
            return false;
        }

        switch ($piece) {
            case 'P': // Pion
                $dir = $isWhite ? -1 : 1;
                $startRow = $isWhite ? 6 : 1;
                // Avance d'une case
                if (0 === $dc && $dr === $dir && !$target) {
                    return true;
                }
                // Avance de deux cases depuis la position initiale
                if (0 === $dc && $fromRow === $startRow && $dr === 2 * $dir && !$target && !$board[$fromRow + $dir][$fromCol]) {
                    return true;
                }
                // Prise diagonale
                if (1 === $absDc && $dr === $dir && $target) {
                    return true;
                }

                return false;
            case 'R': // Tour
                if (0 === $dr && $absDc > 0) {
                    for ($c = \min($fromCol, $toCol) + 1; $c < \max($fromCol, $toCol); ++$c) {
                        if ($board[$fromRow][$c]) {
                            return false;
                        }
                    }

                    return true;
                }
                if (0 === $dc && $absDr > 0) {
                    for ($r = \min($fromRow, $toRow) + 1; $r < \max($fromRow, $toRow); ++$r) {
                        if ($board[$r][$fromCol]) {
                            return false;
                        }
                    }

                    return true;
                }

                return false;
            case 'N': // Cavalier
                return (2 === $absDr && 1 === $absDc) || (1 === $absDr && 2 === $absDc);
            case 'B': // Fou
                if ($absDr === $absDc && $absDr > 0) {
                    $stepR = $dr > 0 ? 1 : -1;
                    $stepC = $dc > 0 ? 1 : -1;
                    for ($i = 1; $i < $absDr; ++$i) {
                        if ($board[$fromRow + $i * $stepR][$fromCol + $i * $stepC]) {
                            return false;
                        }
                    }

                    return true;
                }

                return false;
            case 'Q': // Dame
                // Combine tour et fou
                if ($absDr === $absDc && $absDr > 0) {
                    $stepR = $dr > 0 ? 1 : -1;
                    $stepC = $dc > 0 ? 1 : -1;
                    for ($i = 1; $i < $absDr; ++$i) {
                        if ($board[$fromRow + $i * $stepR][$fromCol + $i * $stepC]) {
                            return false;
                        }
                    }

                    return true;
                }
                if (0 === $dr && $absDc > 0) {
                    for ($c = \min($fromCol, $toCol) + 1; $c < \max($fromCol, $toCol); ++$c) {
                        if ($board[$fromRow][$c]) {
                            return false;
                        }
                    }

                    return true;
                }
                if (0 === $dc && $absDr > 0) {
                    for ($r = \min($fromRow, $toRow) + 1; $r < \max($fromRow, $toRow); ++$r) {
                        if ($board[$r][$fromCol]) {
                            return false;
                        }
                    }

                    return true;
                }

                return false;
            case 'K': // Roi
                return $absDr <= 1 && $absDc <= 1 && ($absDr + $absDc > 0);
        }

        return false;
    }

    /**
     * Vérifie si le roi de la couleur donnée est en échec.
     */
    public function isKingInCheck(array $board, bool $white): bool
    {
        // Trouver la position du roi
        $king = $white ? 'K' : 'k';
        $kingRow = $kingCol = null;
        for ($r = 0; $r < 8; ++$r) {
            for ($c = 0; $c < 8; ++$c) {
                if ($board[$r][$c] === $king) {
                    $kingRow = $r;
                    $kingCol = $c;
                    break 2;
                }
            }
        }
        if (null === $kingRow) {
            return true;
        } // Roi absent = échec
        // Vérifier si une pièce adverse peut capturer le roi
        for ($r = 0; $r < 8; ++$r) {
            for ($c = 0; $c < 8; ++$c) {
                $piece = $board[$r][$c];
                if ('' === $piece || \ctype_upper($piece) === $white) {
                    continue;
                }
                if ($this->isMoveLegal($board, $r, $c, $kingRow, $kingCol)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Convertit un board en FEN simplifié (pour la triple répétition).
     */
    private function boardToFen(array $board, bool $whiteTurn): string
    {
        $fen = '';
        foreach ($board as $row) {
            $empty = 0;
            foreach ($row as $cell) {
                if ('' === $cell) {
                    ++$empty;
                } else {
                    if ($empty > 0) {
                        $fen .= $empty;
                        $empty = 0;
                    }
                    $fen .= $cell;
                }
            }
            if ($empty > 0) {
                $fen .= $empty;
            }
            $fen .= '/';
        }
        $fen = \rtrim($fen, '/');
        $fen .= $whiteTurn ? ' w' : ' b';

        return $fen;
    }
}
