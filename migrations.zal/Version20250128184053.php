<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250128184053 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD variable_symbol VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP variable_symbol');
    }
}
