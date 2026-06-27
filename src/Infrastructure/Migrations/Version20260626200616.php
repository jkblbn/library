<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260626200616 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create book table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE book (
            id UUID NOT NULL,
            serial_number VARCHAR(6) NOT NULL,
            title VARCHAR(255) NOT NULL,
            author VARCHAR(255) NOT NULL,
            is_borrowed BOOLEAN NOT NULL DEFAULT false,
            borrowed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL,
            library_card_number VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
            updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
            deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL,
            PRIMARY KEY(id)
        )');
        $this->addSql('CREATE UNIQUE INDEX book_serial_number_active ON book (serial_number) WHERE deleted_at IS NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX book_serial_number_active');
        $this->addSql('DROP TABLE book');
    }
}