<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221129205956 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE na_palubu_harbour (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, location VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE na_palubu_harbour_na_palubu_user (na_palubu_harbour_id INT NOT NULL, na_palubu_user_id INT NOT NULL, INDEX IDX_5FF0B2DEAF5E5D9D (na_palubu_harbour_id), INDEX IDX_5FF0B2DEF413B56C (na_palubu_user_id), PRIMARY KEY(na_palubu_harbour_id, na_palubu_user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE na_palubu_order (id INT AUTO_INCREMENT NOT NULL, relation_id INT NOT NULL, boat_id INT NOT NULL, date_created DATETIME NOT NULL, INDEX IDX_6104FEEF3256915B (relation_id), INDEX IDX_6104FEEFA1E84A29 (boat_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE na_palubu_harbour_na_palubu_user ADD CONSTRAINT FK_5FF0B2DEAF5E5D9D FOREIGN KEY (na_palubu_harbour_id) REFERENCES na_palubu_harbour (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_harbour_na_palubu_user ADD CONSTRAINT FK_5FF0B2DEF413B56C FOREIGN KEY (na_palubu_user_id) REFERENCES na_palubu_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE na_palubu_order ADD CONSTRAINT FK_6104FEEF3256915B FOREIGN KEY (relation_id) REFERENCES na_palubu_user (id)');
        $this->addSql('ALTER TABLE na_palubu_order ADD CONSTRAINT FK_6104FEEFA1E84A29 FOREIGN KEY (boat_id) REFERENCES na_palubu_boat (id)');
        $this->addSql('ALTER TABLE na_palubu_boat ADD na_palubu_harbour_id INT NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_boat ADD CONSTRAINT FK_913870C3AF5E5D9D FOREIGN KEY (na_palubu_harbour_id) REFERENCES na_palubu_harbour (id)');
        $this->addSql('CREATE INDEX IDX_913870C3AF5E5D9D ON na_palubu_boat (na_palubu_harbour_id)');
        $this->addSql('ALTER TABLE na_palubu_user ADD surname VARCHAR(255) DEFAULT NULL, ADD birthdate DATE DEFAULT NULL, ADD phone VARCHAR(255) DEFAULT NULL, ADD address VARCHAR(255) DEFAULT NULL, ADD city VARCHAR(255) DEFAULT NULL, ADD postalcode VARCHAR(255) DEFAULT NULL, ADD country VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat DROP FOREIGN KEY FK_913870C3AF5E5D9D');
        $this->addSql('ALTER TABLE na_palubu_harbour_na_palubu_user DROP FOREIGN KEY FK_5FF0B2DEAF5E5D9D');
        $this->addSql('DROP TABLE na_palubu_harbour');
        $this->addSql('DROP TABLE na_palubu_harbour_na_palubu_user');
        $this->addSql('DROP TABLE na_palubu_order');
        $this->addSql('DROP INDEX IDX_913870C3AF5E5D9D ON na_palubu_boat');
        $this->addSql('ALTER TABLE na_palubu_boat DROP na_palubu_harbour_id');
        $this->addSql('ALTER TABLE na_palubu_user DROP surname, DROP birthdate, DROP phone, DROP address, DROP city, DROP postalcode, DROP country');
    }
}
