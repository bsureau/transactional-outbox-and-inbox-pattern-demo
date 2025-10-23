<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251017163329 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create auth.outbox table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            <<<'SQL'
                CREATE TABLE auth.outbox (
                    id UUID PRIMARY KEY,
                    type VARCHAR(255) NOT NULL,
                    occurred_on TIMESTAMPTZ NOT NULL,
                    payload JSONB NOT NULL,
                    status VARCHAR(255) NOT NULL,
                    error TEXT DEFAULT NULL
                );
            SQL
        );

        $this->addSql(
            <<<'SQL'
                CREATE INDEX IDX_auth_outbox_status ON auth.outbox (status);
            SQL
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql(
            <<<'SQL'
                DROP INDEX auth.IDX_auth_outbox_status;
           SQL
        );

       $this->addSql(
           <<<'SQL'
                DROP TABLE auth.outbox;
           SQL
       );
    }
}
