<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240513164415 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_price_list ADD main_season_name VARCHAR(255) DEFAULT NULL, ADD main_season_first_date VARCHAR(255) DEFAULT NULL, ADD main_season_second_date VARCHAR(255) DEFAULT NULL, ADD top_season_name VARCHAR(255) DEFAULT NULL, ADD top_season_first_date VARCHAR(255) DEFAULT NULL, ADD top_season_second_date VARCHAR(255) DEFAULT NULL, ADD next_season_name VARCHAR(255) DEFAULT NULL, ADD next_season_first_date VARCHAR(255) DEFAULT NULL, ADD next_season_second_date VARCHAR(255) DEFAULT NULL, ADD week_name VARCHAR(255) DEFAULT NULL, ADD week_description VARCHAR(255) DEFAULT NULL, ADD long_week_name VARCHAR(255) DEFAULT NULL, ADD long_week_description VARCHAR(255) DEFAULT NULL, ADD short_week_name VARCHAR(255) DEFAULT NULL, ADD short_week_description VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_price_list DROP main_season_name, DROP main_season_first_date, DROP main_season_second_date, DROP top_season_name, DROP top_season_first_date, DROP top_season_second_date, DROP next_season_name, DROP next_season_first_date, DROP next_season_second_date, DROP week_name, DROP week_description, DROP long_week_name, DROP long_week_description, DROP short_week_name, DROP short_week_description');
    }
}
