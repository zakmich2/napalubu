<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220908172252 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_boat (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, evidence VARCHAR(255) NOT NULL, length VARCHAR(255) NOT NULL, width VARCHAR(255) NOT NULL, max_dive VARCHAR(255) NOT NULL, height_above_water_level VARCHAR(255) NOT NULL, presure VARCHAR(255) NOT NULL, hull_construction VARCHAR(255) NOT NULL, engine VARCHAR(255) NOT NULL, speed VARCHAR(255) NOT NULL, room_count VARCHAR(255) NOT NULL, max_persons VARCHAR(255) NOT NULL, beds_count VARCHAR(255) NOT NULL, anchors VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE na_palubu_boat');
    }
}
