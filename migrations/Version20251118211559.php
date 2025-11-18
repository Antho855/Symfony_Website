<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251118211559 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo_logement ADD logement_id INT NOT NULL');
        $this->addSql('ALTER TABLE photo_logement ADD CONSTRAINT FK_63C15BDD58ABF955 FOREIGN KEY (logement_id) REFERENCES logement (id)');
        $this->addSql('CREATE INDEX IDX_63C15BDD58ABF955 ON photo_logement (logement_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo_logement DROP FOREIGN KEY FK_63C15BDD58ABF955');
        $this->addSql('DROP INDEX IDX_63C15BDD58ABF955 ON photo_logement');
        $this->addSql('ALTER TABLE photo_logement DROP logement_id');
    }
}
