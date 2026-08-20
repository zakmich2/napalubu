<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230223183925 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_order_na_palubu_additional_service (na_palubu_order_id INT NOT NULL, na_palubu_additional_service_id INT NOT NULL, INDEX IDX_7D6AAD2649AD5AE6 (na_palubu_order_id), INDEX IDX_7D6AAD26CA0C1352 (na_palubu_additional_service_id), PRIMARY KEY(na_palubu_order_id, na_palubu_additional_service_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service ADD CONSTRAINT FK_7D6AAD2649AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order_na_palubu_additional_service ADD CONSTRAINT FK_7D6AAD26CA0C1352 FOREIGN KEY (na_palubu_additional_service_id) REFERENCES na_palubu_additional_service (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE na_palubu_order_na_palubu_additional_service');
    }
}
