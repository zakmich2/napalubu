<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230130174827 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order ADD term_id INT NOT NULL');
        $this->addSql('ALTER TABLE na_palubu_order ADD CONSTRAINT FK_6104FEEFE2C35FC FOREIGN KEY (term_id) REFERENCES na_palubu_order_term (id)');
        $this->addSql('CREATE INDEX IDX_6104FEEFE2C35FC ON na_palubu_order (term_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order DROP FOREIGN KEY FK_6104FEEFE2C35FC');
        $this->addSql('DROP INDEX IDX_6104FEEFE2C35FC ON na_palubu_order');
        $this->addSql('ALTER TABLE na_palubu_order DROP term_id');
    }
}
