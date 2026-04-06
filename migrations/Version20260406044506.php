<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260406044506 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_shop_relation (id SERIAL NOT NULL, user_id UUID NOT NULL, shop_id UUID NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_57BF108FA76ED395 ON user_shop_relation (user_id)');
        $this->addSql('CREATE INDEX IDX_57BF108F4D16C4DD ON user_shop_relation (shop_id)');
        $this->addSql('COMMENT ON COLUMN user_shop_relation.user_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN user_shop_relation.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('ALTER TABLE user_shop_relation ADD CONSTRAINT FK_57BF108FA76ED395 FOREIGN KEY (user_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_shop_relation ADD CONSTRAINT FK_57BF108F4D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_invoice ADD CONSTRAINT FK_661FBE0F8D9F6D38 FOREIGN KEY (order_id) REFERENCES "order" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_661FBE0F8D9F6D38 ON order_invoice (order_id)');
        $this->addSql('ALTER TABLE order_item DROP is_deleted');
        $this->addSql('ALTER TABLE order_payment_history DROP is_deleted');
        $this->addSql('ALTER TABLE product DROP is_deleted');
        $this->addSql('ALTER TABLE product_attribute DROP is_deleted');
        $this->addSql('ALTER TABLE product_category DROP is_deleted');
        $this->addSql('ALTER TABLE product_variant DROP is_deleted');
        $this->addSql('ALTER TABLE shop DROP is_deleted');
        $this->addSql('ALTER TABLE users DROP CONSTRAINT fk_1483a5e94d16c4dd');
        $this->addSql('DROP INDEX uniq_1483a5e94d16c4dd');
        $this->addSql('ALTER TABLE users DROP shop_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE user_shop_relation DROP CONSTRAINT FK_57BF108FA76ED395');
        $this->addSql('ALTER TABLE user_shop_relation DROP CONSTRAINT FK_57BF108F4D16C4DD');
        $this->addSql('DROP TABLE user_shop_relation');
        $this->addSql('ALTER TABLE shop ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE order_invoice DROP CONSTRAINT FK_661FBE0F8D9F6D38');
        $this->addSql('DROP INDEX IDX_661FBE0F8D9F6D38');
        $this->addSql('ALTER TABLE "users" ADD shop_id UUID DEFAULT NULL');
        $this->addSql('COMMENT ON COLUMN "users".shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('ALTER TABLE "users" ADD CONSTRAINT fk_1483a5e94d16c4dd FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE UNIQUE INDEX uniq_1483a5e94d16c4dd ON "users" (shop_id)');
        $this->addSql('ALTER TABLE product_variant ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE product ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE product_category ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE product_attribute ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE order_payment_history ADD is_deleted BOOLEAN DEFAULT false');
        $this->addSql('ALTER TABLE order_item ADD is_deleted BOOLEAN DEFAULT false');
    }
}
