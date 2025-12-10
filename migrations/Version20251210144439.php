<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251210144439 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE countries (code CHAR(2) NOT NULL, tax NUMERIC(5, 2) NOT NULL, PRIMARY KEY (code))');
        $this->addSql('INSERT INTO countries (code, tax) VALUES (\'DE\', 19), (\'IT\', 22), (\'FR\', 20), (\'GR\', 24)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE countries');
    }
}
