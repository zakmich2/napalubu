<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230206183144 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order_term ADD boat_id INT DEFAULT NULL, ADD prize DOUBLE PRECISION NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_term ADD CONSTRAINT FK_4FF85436A1E84A29 FOREIGN KEY (boat_id) REFERENCES na_palubu_boat (id)');
        $this->addSql('CREATE INDEX IDX_4FF85436A1E84A29 ON na_palubu_order_term (boat_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order_term DROP FOREIGN KEY FK_4FF85436A1E84A29');
        $this->addSql('DROP INDEX IDX_4FF85436A1E84A29 ON na_palubu_order_term');
        $this->addSql('ALTER TABLE na_palubu_order_term DROP boat_id, DROP prize');
    }
}
