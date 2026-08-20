<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241112180529 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_term ADD occupied TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT NULL, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_term DROP occupied');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT 1, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }
}
