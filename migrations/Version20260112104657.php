<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version202XXXXXXX extends AbstractMigration // Garde le nom de TA classe générée
{
    public function getDescription(): string
    {
        return 'Force la colonne sent_date en DATETIME';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE message MODIFY sent_date DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE message MODIFY sent_date DATE NOT NULL');
    }
}
