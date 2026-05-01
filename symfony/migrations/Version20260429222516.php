<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260429222516 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE entity (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE formula (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, unit VARCHAR(64) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE formula_argument (id INT AUTO_INCREMENT NOT NULL, indicator_id INT NOT NULL, formula_id INT NOT NULL, INDEX IDX_CFD913114402854A (indicator_id), INDEX IDX_CFD91311A50A6386 (formula_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE formula_result (id INT AUTO_INCREMENT NOT NULL, value DOUBLE PRECISION NOT NULL, time_period VARCHAR(255) NOT NULL, formula_id INT NOT NULL, entity_id INT NOT NULL, INDEX IDX_1E5513C0A50A6386 (formula_id), INDEX IDX_1E5513C081257D5D (entity_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE indicator (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, гunit VARCHAR(12) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE indicator_value (id INT AUTO_INCREMENT NOT NULL, value DOUBLE PRECISION NOT NULL, time DATETIME NOT NULL, indicator_id INT NOT NULL, entity_id INT NOT NULL, INDEX IDX_D18506234402854A (indicator_id), INDEX IDX_D185062381257D5D (entity_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE industry (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, organization_id_id INT NOT NULL, INDEX IDX_CDFA6CA0F1C37890 (organization_id_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE industry_entity (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, industry_id INT NOT NULL, entity_id INT NOT NULL, INDEX IDX_4925C1832B19A734 (industry_id), INDEX IDX_4925C18381257D5D (entity_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE organization (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, fio VARCHAR(255) NOT NULL, post VARCHAR(255) NOT NULL, login VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, organization_id INT NOT NULL, INDEX IDX_8D93D64932C8A3DE (organization_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE formula_argument ADD CONSTRAINT FK_CFD913114402854A FOREIGN KEY (indicator_id) REFERENCES indicator (id)');
        $this->addSql('ALTER TABLE formula_argument ADD CONSTRAINT FK_CFD91311A50A6386 FOREIGN KEY (formula_id) REFERENCES formula (id)');
        $this->addSql('ALTER TABLE formula_result ADD CONSTRAINT FK_1E5513C0A50A6386 FOREIGN KEY (formula_id) REFERENCES formula (id)');
        $this->addSql('ALTER TABLE formula_result ADD CONSTRAINT FK_1E5513C081257D5D FOREIGN KEY (entity_id) REFERENCES entity (id)');
        $this->addSql('ALTER TABLE indicator_value ADD CONSTRAINT FK_D18506234402854A FOREIGN KEY (indicator_id) REFERENCES indicator (id)');
        $this->addSql('ALTER TABLE indicator_value ADD CONSTRAINT FK_D185062381257D5D FOREIGN KEY (entity_id) REFERENCES entity (id)');
        $this->addSql('ALTER TABLE industry ADD CONSTRAINT FK_CDFA6CA0F1C37890 FOREIGN KEY (organization_id_id) REFERENCES organization (id)');
        $this->addSql('ALTER TABLE industry_entity ADD CONSTRAINT FK_4925C1832B19A734 FOREIGN KEY (industry_id) REFERENCES industry (id)');
        $this->addSql('ALTER TABLE industry_entity ADD CONSTRAINT FK_4925C18381257D5D FOREIGN KEY (entity_id) REFERENCES entity (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D64932C8A3DE FOREIGN KEY (organization_id) REFERENCES organization (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE formula_argument DROP FOREIGN KEY FK_CFD913114402854A');
        $this->addSql('ALTER TABLE formula_argument DROP FOREIGN KEY FK_CFD91311A50A6386');
        $this->addSql('ALTER TABLE formula_result DROP FOREIGN KEY FK_1E5513C0A50A6386');
        $this->addSql('ALTER TABLE formula_result DROP FOREIGN KEY FK_1E5513C081257D5D');
        $this->addSql('ALTER TABLE indicator_value DROP FOREIGN KEY FK_D18506234402854A');
        $this->addSql('ALTER TABLE indicator_value DROP FOREIGN KEY FK_D185062381257D5D');
        $this->addSql('ALTER TABLE industry DROP FOREIGN KEY FK_CDFA6CA0F1C37890');
        $this->addSql('ALTER TABLE industry_entity DROP FOREIGN KEY FK_4925C1832B19A734');
        $this->addSql('ALTER TABLE industry_entity DROP FOREIGN KEY FK_4925C18381257D5D');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D64932C8A3DE');
        $this->addSql('DROP TABLE entity');
        $this->addSql('DROP TABLE formula');
        $this->addSql('DROP TABLE formula_argument');
        $this->addSql('DROP TABLE formula_result');
        $this->addSql('DROP TABLE indicator');
        $this->addSql('DROP TABLE indicator_value');
        $this->addSql('DROP TABLE industry');
        $this->addSql('DROP TABLE industry_entity');
        $this->addSql('DROP TABLE organization');
        $this->addSql('DROP TABLE user');
    }
}
