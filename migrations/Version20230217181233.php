<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230217181233 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat DROP FOREIGN KEY na_palubu_boat_ibfk_1');
        $this->addSql('DROP INDEX operator_id ON na_palubu_boat');
        $this->addSql('CREATE INDEX IDX_913870C3584598A3 ON na_palubu_boat (operator_id)');
        $this->addSql('ALTER TABLE na_palubu_boat ADD CONSTRAINT na_palubu_boat_ibfk_1 FOREIGN KEY (operator_id) REFERENCES na_palubu_operator_organization (id)');
        $this->addSql('ALTER TABLE na_palubu_operator_organization ADD responsible_person_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_operator_organization ADD CONSTRAINT FK_7CC7D9B0EF64F467 FOREIGN KEY (responsible_person_id) REFERENCES na_palubu_user (id)');
        $this->addSql('CREATE INDEX IDX_7CC7D9B0EF64F467 ON na_palubu_operator_organization (responsible_person_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_boat DROP FOREIGN KEY FK_913870C3584598A3');
        $this->addSql('DROP INDEX idx_913870c3584598a3 ON na_palubu_boat');
        $this->addSql('CREATE INDEX operator_id ON na_palubu_boat (operator_id)');
        $this->addSql('ALTER TABLE na_palubu_boat ADD CONSTRAINT FK_913870C3584598A3 FOREIGN KEY (operator_id) REFERENCES na_palubu_operator_organization (id)');
        $this->addSql('ALTER TABLE na_palubu_operator_organization DROP FOREIGN KEY FK_7CC7D9B0EF64F467');
        $this->addSql('DROP INDEX IDX_7CC7D9B0EF64F467 ON na_palubu_operator_organization');
        $this->addSql('ALTER TABLE na_palubu_operator_organization DROP responsible_person_id');
    }
}
