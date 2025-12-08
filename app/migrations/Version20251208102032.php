<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251208102032 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game ADD white_player_id INT DEFAULT NULL, ADD black_player_id INT DEFAULT NULL, DROP white_player, DROP black_player');
        $this->addSql('ALTER TABLE game ADD CONSTRAINT FK_232B318C4D532BBD FOREIGN KEY (white_player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE game ADD CONSTRAINT FK_232B318C53EF797A FOREIGN KEY (black_player_id) REFERENCES player (id)');
        $this->addSql('CREATE INDEX IDX_232B318C4D532BBD ON game (white_player_id)');
        $this->addSql('CREATE INDEX IDX_232B318C53EF797A ON game (black_player_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game DROP FOREIGN KEY FK_232B318C4D532BBD');
        $this->addSql('ALTER TABLE game DROP FOREIGN KEY FK_232B318C53EF797A');
        $this->addSql('DROP INDEX IDX_232B318C4D532BBD ON game');
        $this->addSql('DROP INDEX IDX_232B318C53EF797A ON game');
        $this->addSql('ALTER TABLE game ADD white_player VARCHAR(255) NOT NULL, ADD black_player VARCHAR(255) NOT NULL, DROP white_player_id, DROP black_player_id');
    }
}
