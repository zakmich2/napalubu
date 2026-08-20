<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241017185347 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_user ADD user_discount_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_user ADD CONSTRAINT FK_C4C525C0E567A88A FOREIGN KEY (user_discount_id) REFERENCES user_discount (id)');
        $this->addSql('CREATE INDEX IDX_C4C525C0E567A88A ON na_palubu_user (user_discount_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_user DROP FOREIGN KEY FK_C4C525C0E567A88A');
        $this->addSql('DROP INDEX IDX_C4C525C0E567A88A ON na_palubu_user');
        $this->addSql('ALTER TABLE na_palubu_user DROP user_discount_id');
    }
}
