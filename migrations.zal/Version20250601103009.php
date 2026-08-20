<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250601103009 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_boat_na_palubu_additional_service (na_palubu_boat_id INT NOT NULL, na_palubu_additional_service_id INT NOT NULL, INDEX IDX_72137AE5F2952CD0 (na_palubu_boat_id), INDEX IDX_72137AE5CA0C1352 (na_palubu_additional_service_id), PRIMARY KEY(na_palubu_boat_id, na_palubu_additional_service_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_additional_service ADD CONSTRAINT FK_72137AE5F2952CD0 FOREIGN KEY (na_palubu_boat_id) REFERENCES na_palubu_boat (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_additional_service ADD CONSTRAINT FK_72137AE5CA0C1352 FOREIGN KEY (na_palubu_additional_service_id) REFERENCES na_palubu_additional_service (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_price_list DROP show_second_season_col');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_additional_service DROP FOREIGN KEY FK_72137AE5F2952CD0');
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_additional_service DROP FOREIGN KEY FK_72137AE5CA0C1352');
        $this->addSql('DROP TABLE na_palubu_boat_na_palubu_additional_service');
        $this->addSql('ALTER TABLE na_palubu_price_list ADD show_second_season_col TINYINT(1) NOT NULL');
    }
}
