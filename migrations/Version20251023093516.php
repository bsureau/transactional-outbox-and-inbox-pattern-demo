<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251023093516 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create notification.inbox table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            <<<'SQL'
                CREATE TABLE notification.inbox (
                    id UUID PRIMARY KEY,
                    type VARCHAR(255) NOT NULL,
                    received_on TIMESTAMPTZ NOT NULL,
                    payload JSONB NOT NULL,
                    status VARCHAR(255) NOT NULL,
                    error TEXT DEFAULT NULL
                );
            SQL
        );

        $this->addSql(
            <<<'SQL'
                CREATE INDEX IDX_notification_inbox_status ON notification.inbox (status);
            SQL
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql(
            <<<'SQL'
                DROP INDEX notification.IDX_notification_inbox_status;
           SQL
        );

        $this->addSql(
            <<<'SQL'
                DROP TABLE notification.inbox;
           SQL
        );
    }
}
