<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230223171709 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD na_palubu_order_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE na_palubu_order_payment ADD CONSTRAINT FK_48120FD249AD5AE6 FOREIGN KEY (na_palubu_order_id) REFERENCES na_palubu_order (id)');
        $this->addSql('CREATE INDEX IDX_48120FD249AD5AE6 ON na_palubu_order_payment (na_palubu_order_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP FOREIGN KEY FK_48120FD249AD5AE6');
        $this->addSql('DROP INDEX IDX_48120FD249AD5AE6 ON na_palubu_order_payment');
        $this->addSql('ALTER TABLE na_palubu_order_payment DROP na_palubu_order_id');
    }
}
