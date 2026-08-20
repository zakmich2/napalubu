<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220908173215 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_boat_na_palubu_boat_equipment (na_palubu_boat_id INT NOT NULL, na_palubu_boat_equipment_id INT NOT NULL, INDEX IDX_DFE0E1D9F2952CD0 (na_palubu_boat_id), INDEX IDX_DFE0E1D933839B5F (na_palubu_boat_equipment_id), PRIMARY KEY(na_palubu_boat_id, na_palubu_boat_equipment_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE na_palubu_boat_equipment (id INT AUTO_INCREMENT NOT NULL, type INT NOT NULL, equipment_item VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_boat_equipment ADD CONSTRAINT FK_DFE0E1D9F2952CD0 FOREIGN KEY (na_palubu_boat_id) REFERENCES na_palubu_boat (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_boat_equipment ADD CONSTRAINT FK_DFE0E1D933839B5F FOREIGN KEY (na_palubu_boat_equipment_id) REFERENCES na_palubu_boat_equipment (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat_na_palubu_boat_equipment DROP FOREIGN KEY FK_DFE0E1D933839B5F');
        $this->addSql('DROP TABLE na_palubu_boat_na_palubu_boat_equipment');
        $this->addSql('DROP TABLE na_palubu_boat_equipment');
    }
}
