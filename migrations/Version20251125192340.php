<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125192340 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation ADD housing_id INT NOT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955AD5873E3 FOREIGN KEY (housing_id) REFERENCES housing (id)');
        $this->addSql('CREATE INDEX IDX_42C84955AD5873E3 ON reservation (housing_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955AD5873E3');
        $this->addSql('DROP INDEX IDX_42C84955AD5873E3 ON reservation');
        $this->addSql('ALTER TABLE reservation DROP housing_id');
    }
}
