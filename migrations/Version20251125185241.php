<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125185241 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE housing_photo ADD housing_id INT NOT NULL');
        $this->addSql('ALTER TABLE housing_photo ADD CONSTRAINT FK_C7B442D8AD5873E3 FOREIGN KEY (housing_id) REFERENCES housing (id)');
        $this->addSql('CREATE INDEX IDX_C7B442D8AD5873E3 ON housing_photo (housing_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE housing_photo DROP FOREIGN KEY FK_C7B442D8AD5873E3');
        $this->addSql('DROP INDEX IDX_C7B442D8AD5873E3 ON housing_photo');
        $this->addSql('ALTER TABLE housing_photo DROP housing_id');
    }
}
