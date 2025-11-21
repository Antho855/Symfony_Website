<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251121075911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE utilisateur ADD habitation_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B312708B4D FOREIGN KEY (habitation_id) REFERENCES logement (id)');
        $this->addSql('CREATE INDEX IDX_1D1C63B312708B4D ON utilisateur (habitation_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B312708B4D');
        $this->addSql('DROP INDEX IDX_1D1C63B312708B4D ON utilisateur');
        $this->addSql('ALTER TABLE utilisateur DROP habitation_id');
    }
}
