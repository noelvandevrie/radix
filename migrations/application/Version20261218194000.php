<?php

declare(strict_types=1);

namespace Application\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261218194000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add externalUrl column to SignupList';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE SignupList ADD externalUrl VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE SignupList DROP externalUrl');
    }
}
