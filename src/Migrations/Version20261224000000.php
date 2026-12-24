<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261224000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow apples to store the full eaten percentage.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE apples MODIFY eat_percent NUMERIC(5, 2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE apples MODIFY eat_percent NUMERIC(2, 2) DEFAULT NULL');
    }
}
