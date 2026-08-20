<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240409162659 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat ADD prize_list_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_boat ADD CONSTRAINT FK_913870C38D3374F5 FOREIGN KEY (prize_list_id) REFERENCES na_palubu_price_list (id)');
        $this->addSql('CREATE INDEX IDX_913870C38D3374F5 ON na_palubu_boat (prize_list_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat DROP FOREIGN KEY FK_913870C38D3374F5');
        $this->addSql('DROP INDEX IDX_913870C38D3374F5 ON na_palubu_boat');
        $this->addSql('ALTER TABLE na_palubu_boat DROP prize_list_id');
    }
}
