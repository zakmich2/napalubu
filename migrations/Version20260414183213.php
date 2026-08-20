<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260414183213 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_sent_email (id INT AUTO_INCREMENT NOT NULL, email_from VARCHAR(255) NOT NULL, email_to VARCHAR(255) NOT NULL, email_subject VARCHAR(255) NOT NULL, email_content LONGTEXT DEFAULT NULL, date_time_sent DATETIME NOT NULL, email_cc VARCHAR(255) NOT NULL, email_bcc VARCHAR(255) DEFAULT NULL, email_attachment VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE na_palubu_temp_user_discount (id INT AUTO_INCREMENT NOT NULL, discount_id INT NOT NULL, email VARCHAR(255) NOT NULL, INDEX IDX_9F73B66D4C7C611F (discount_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_temp_user_discount ADD CONSTRAINT FK_9F73B66D4C7C611F FOREIGN KEY (discount_id) REFERENCES user_discount (id)');
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service DROP FOREIGN KEY FK_7D6AAD2649AD5AE6');
        $this->addSql('DROP INDEX order_addservice_foreign_key ON na_palubu_order_na_palubu_additional_service');
        $this->addSql('CREATE INDEX IDX_7D6AAD2649AD5AE6 ON na_palubu_order_na_palubu_additional_service (na_palubu_order_id)');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service ADD CONSTRAINT FK_7D6AAD2649AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP FOREIGN KEY FK_48120FD249AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD CONSTRAINT FK_48120FD249AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id)');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT NULL, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_temp_user_discount DROP FOREIGN KEY FK_9F73B66D4C7C611F');
        $this->addSql('DROP TABLE na_palubu_sent_email');
        $this->addSql('DROP TABLE na_palubu_temp_user_discount');
        $this->addSql('ALTER TABLE na_palubu_boat_equipment CHANGE equipment_name equipment_name VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service DROP FOREIGN KEY FK_7D6AAD2649AD5AE6');
        $this->addSql('DROP INDEX idx_7d6aad2649ad5ae6 ON na_palubu_order_na_palubu_additional_service');
        $this->addSql('CREATE INDEX order_addService_foreign_key ON na_palubu_order_na_palubu_additional_service (na_palubu_order_id)');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service ADD CONSTRAINT FK_7D6AAD2649AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP FOREIGN KEY FK_48120FD249AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD CONSTRAINT FK_48120FD249AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT 1, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }
}
