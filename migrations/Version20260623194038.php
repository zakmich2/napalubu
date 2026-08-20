<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260623194038 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_order_na_palubu_sent_email (na_palubu_order_id INT NOT NULL, na_palubu_sent_email_id INT NOT NULL, INDEX IDX_B25CBBE149AD5AE6 (na_palubu_order_id), INDEX IDX_B25CBBE1F600679F (na_palubu_sent_email_id), PRIMARY KEY(na_palubu_order_id, na_palubu_sent_email_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_sent_email ADD CONSTRAINT FK_B25CBBE149AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_sent_email ADD CONSTRAINT FK_B25CBBE1F600679F FOREIGN KEY (na_palubu_sent_email_id) REFERENCES na_palubu_sent_email (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service ADD CONSTRAINT FK_7D6AAD2649AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP FOREIGN KEY FK_48120FD249AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD CONSTRAINT FK_48120FD249AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id)');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT NULL, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_sent_email DROP FOREIGN KEY FK_B25CBBE149AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_sent_email DROP FOREIGN KEY FK_B25CBBE1F600679F');
        $this->addSql('DROP TABLE na_palubu_order_na_palubu_sent_email');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service DROP FOREIGN KEY FK_7D6AAD2649AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP FOREIGN KEY FK_48120FD249AD5AE6');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD CONSTRAINT FK_48120FD249AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_user CHANGE user_discount_id user_discount_id INT DEFAULT 1, CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }
}
