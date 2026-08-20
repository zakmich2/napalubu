<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230207181937 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat ADD operator_id INT NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_boat ADD CONSTRAINT FK_913870C3584598A3 FOREIGN KEY (operator_id) REFERENCES na_palubu_operator_organization (id)');
        $this->addSql('CREATE INDEX IDX_913870C3584598A3 ON na_palubu_boat (operator_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat DROP FOREIGN KEY FK_913870C3584598A3');
        $this->addSql('DROP INDEX IDX_913870C3584598A3 ON na_palubu_boat');
        $this->addSql('ALTER TABLE na_palubu_boat DROP operator_id');
    }
}
