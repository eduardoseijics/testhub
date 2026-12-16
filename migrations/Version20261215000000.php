<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the projects table with persisted project memberships';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE projects (
            id VARCHAR(36) NOT NULL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            description VARCHAR(1000),
            owner_id VARCHAR(36) NOT NULL,
            status VARCHAR(20) NOT NULL,
            members JSONB NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE projects');
    }
}
