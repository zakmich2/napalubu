<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250531132238 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_price_list ADD row4_name VARCHAR(255) DEFAULT NULL, ADD row4_description VARCHAR(255) DEFAULT NULL, ADD row5_name VARCHAR(255) DEFAULT NULL, ADD row5_description VARCHAR(255) DEFAULT NULL, ADD row6_name VARCHAR(255) DEFAULT NULL, ADD row6_description VARCHAR(255) DEFAULT NULL, ADD main_season_row4_prize DOUBLE PRECISION DEFAULT NULL, ADD main_season_row5_prize DOUBLE PRECISION DEFAULT NULL, ADD main_season_row6_prize DOUBLE PRECISION DEFAULT NULL, ADD top_season_row4_prize DOUBLE PRECISION DEFAULT NULL, ADD top_season_row5_prize DOUBLE PRECISION DEFAULT NULL, ADD top_season_row6_prize DOUBLE PRECISION DEFAULT NULL, ADD second_season_row4_prize DOUBLE PRECISION DEFAULT NULL, ADD second_season_row5_prize DOUBLE PRECISION DEFAULT NULL, ADD second_season_row6_prize DOUBLE PRECISION DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_price_list DROP row4_name, DROP row4_description, DROP row5_name, DROP row5_description, DROP row6_name, DROP row6_description, DROP main_season_row4_prize, DROP main_season_row5_prize, DROP main_season_row6_prize, DROP top_season_row4_prize, DROP top_season_row5_prize, DROP top_season_row6_prize, DROP second_season_row4_prize, DROP second_season_row5_prize, DROP second_season_row6_prize');
    }
}
