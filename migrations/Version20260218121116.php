<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260218121116 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product ADD quantity_sold INT DEFAULT NULL');
        $this->addSql('ALTER TABLE product ADD average_rating DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER INDEX idx_2d0b0420d60322ac RENAME TO IDX_D56EBEECD60322AC');
        $this->addSql('ALTER INDEX idx_2d0b0420fed90cca RENAME TO IDX_D56EBEECFED90CCA');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER INDEX idx_d56ebeecd60322ac RENAME TO idx_2d0b0420d60322ac');
        $this->addSql('ALTER INDEX idx_d56ebeecfed90cca RENAME TO idx_2d0b0420fed90cca');
        $this->addSql('ALTER TABLE product DROP quantity_sold');
        $this->addSql('ALTER TABLE product DROP average_rating');
    }
}
