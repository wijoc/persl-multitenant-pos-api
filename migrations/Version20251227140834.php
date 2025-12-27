<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251227140834 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bank_account (id SERIAL NOT NULL, static_qris_image_id UUID DEFAULT NULL, shop_id UUID NOT NULL, uid UUID NOT NULL, account_name VARCHAR(255) NOT NULL, account_number VARCHAR(255) NOT NULL, bank_name VARCHAR(255) NOT NULL, bank_code VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_53A23E0A539B0606 ON bank_account (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_53A23E0A4B433DE1 ON bank_account (static_qris_image_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_53A23E0A4D16C4DD ON bank_account (shop_id)');
        $this->addSql('COMMENT ON COLUMN bank_account.static_qris_image_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN bank_account.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN bank_account.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE cart (id SERIAL NOT NULL, product_id UUID NOT NULL, session_id VARCHAR(255) NOT NULL, quantity INT NOT NULL, note TEXT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BA388B74584665A ON cart (product_id)');
        $this->addSql('COMMENT ON COLUMN cart.product_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE ewallet_account (id SERIAL NOT NULL, static_qris_image_id UUID DEFAULT NULL, shop_id UUID NOT NULL, uid UUID NOT NULL, account_name VARCHAR(255) NOT NULL, platform VARCHAR(255) DEFAULT \'other\' NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7BE6F2FA539B0606 ON ewallet_account (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7BE6F2FA4B433DE1 ON ewallet_account (static_qris_image_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7BE6F2FA4D16C4DD ON ewallet_account (shop_id)');
        $this->addSql('COMMENT ON COLUMN ewallet_account.static_qris_image_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN ewallet_account.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN ewallet_account.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE media_library (id SERIAL NOT NULL, user_id UUID NOT NULL, shop_id UUID DEFAULT NULL, uid UUID DEFAULT NULL, path VARCHAR(255) NOT NULL, mime VARCHAR(255) NOT NULL, title VARCHAR(255) DEFAULT NULL, alt VARCHAR(255) DEFAULT NULL, size INT DEFAULT 0, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C0571EF5539B0606 ON media_library (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C0571EF5A76ED395 ON media_library (user_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C0571EF54D16C4DD ON media_library (shop_id)');
        $this->addSql('COMMENT ON COLUMN media_library.user_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN media_library.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN media_library.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE media_usage (id SERIAL NOT NULL, resource_id UUID NOT NULL, resource_type VARCHAR(255) NOT NULL, media_id UUID NOT NULL, type VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CFF29AC189329D25 ON media_usage (resource_id)');
        $this->addSql('COMMENT ON COLUMN media_usage.resource_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN media_usage.media_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE "order" (id SERIAL NOT NULL, shop_id UUID NOT NULL, customer_id UUID NOT NULL, uid UUID NOT NULL, shop_order_id VARCHAR(255) NOT NULL, total_order NUMERIC(10, 2) DEFAULT \'0\' NOT NULL, total_paid NUMERIC(10, 2) DEFAULT \'0\' NOT NULL, payment_status VARCHAR(255) NOT NULL, order_status VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5299398539B0606 ON "order" (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5299398562797AE ON "order" (shop_order_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F52993984D16C4DD ON "order" (shop_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F52993989395C3F3 ON "order" (customer_id)');
        $this->addSql('COMMENT ON COLUMN "order".shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN "order".customer_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN "order".uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE order_invoice (id SERIAL NOT NULL, uuid UUID NOT NULL, order_id UUID NOT NULL, invoiced_price NUMERIC(10, 2) NOT NULL, due_date TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN order_invoice.uuid IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_invoice.order_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE order_item (id SERIAL NOT NULL, order_id UUID NOT NULL, product_id UUID NOT NULL, uid UUID NOT NULL, product_price NUMERIC(10, 2) DEFAULT \'0\', product_detail_history JSON DEFAULT NULL, quantity INT NOT NULL, item_note TEXT DEFAULT NULL, item_meta JSON DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_52EA1F098D9F6D38 ON order_item (order_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_52EA1F094584665A ON order_item (product_id)');
        $this->addSql('COMMENT ON COLUMN order_item.order_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_item.product_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_item.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE order_payment_history (id SERIAL NOT NULL, order_id UUID NOT NULL, payment_method_id UUID NOT NULL, bank_account_id UUID NOT NULL, ewallet_account_id UUID NOT NULL, uid UUID NOT NULL, invoice_id UUID NOT NULL, invoice_status VARCHAR(255) NOT NULL, is_refund BOOLEAN DEFAULT false, paid NUMERIC(10, 2) DEFAULT \'0\', paid_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFD539B0606 ON order_payment_history (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFD2989F1FD ON order_payment_history (invoice_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFD8D9F6D38 ON order_payment_history (order_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFD5AA1164F ON order_payment_history (payment_method_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFD12CB990C ON order_payment_history (bank_account_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F5FABDFDB1F1F73F ON order_payment_history (ewallet_account_id)');
        $this->addSql('COMMENT ON COLUMN order_payment_history.order_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_payment_history.payment_method_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_payment_history.bank_account_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_payment_history.ewallet_account_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_payment_history.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN order_payment_history.invoice_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE payment_method (id SERIAL NOT NULL, uid UUID NOT NULL, name VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7B61A1F6539B0606 ON payment_method (uid)');
        $this->addSql('COMMENT ON COLUMN payment_method.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE permission (id SERIAL NOT NULL, uid UUID NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, only_superadmin_grant BOOLEAN DEFAULT false, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_E04992AA539B0606 ON permission (uid)');
        $this->addSql('COMMENT ON COLUMN permission.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE product (id SERIAL NOT NULL, uid UUID NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, price NUMERIC(10, 2) DEFAULT \'0\', description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D34A04AD539B0606 ON product (uid)');
        $this->addSql('COMMENT ON COLUMN product.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE product_attribute (id SERIAL NOT NULL, parent_id UUID NOT NULL, shop_id UUID NOT NULL, uid UUID NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_94DA5976539B0606 ON product_attribute (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_94DA5976727ACA70 ON product_attribute (parent_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_94DA59764D16C4DD ON product_attribute (shop_id)');
        $this->addSql('COMMENT ON COLUMN product_attribute.parent_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN product_attribute.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN product_attribute.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE product_category (id SERIAL NOT NULL, parent_id UUID NOT NULL, shop_id UUID NOT NULL, uid UUID NOT NULL, name VARCHAR(225) NOT NULL, slug VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CDFC7356539B0606 ON product_category (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CDFC7356727ACA70 ON product_category (parent_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CDFC73564D16C4DD ON product_category (shop_id)');
        $this->addSql('COMMENT ON COLUMN product_category.parent_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN product_category.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN product_category.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE product_category_relation (id SERIAL NOT NULL, product_id UUID NOT NULL, category_id UUID NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6176F1614584665A ON product_category_relation (product_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6176F16112469DE2 ON product_category_relation (category_id)');
        $this->addSql('COMMENT ON COLUMN product_category_relation.product_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN product_category_relation.category_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE product_meta (id SERIAL NOT NULL, key VARCHAR(50) NOT NULL, value VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE product_variant (id SERIAL NOT NULL, uid UUID NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, sku VARCHAR(255) DEFAULT NULL, price NUMERIC(10, 2) DEFAULT \'0\' NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_209AA41D539B0606 ON product_variant (uid)');
        $this->addSql('COMMENT ON COLUMN product_variant.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE role (id SERIAL NOT NULL, uid UUID NOT NULL, name VARCHAR(50) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_57698A6A539B0606 ON role (uid)');
        $this->addSql('COMMENT ON COLUMN role.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE role_permission_relationship (id SERIAL NOT NULL, role_id UUID NOT NULL, permission_id UUID NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_2D0B0420D60322AC ON role_permission_relationship (role_id)');
        $this->addSql('CREATE INDEX IDX_2D0B0420FED90CCA ON role_permission_relationship (permission_id)');
        $this->addSql('COMMENT ON COLUMN role_permission_relationship.role_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN role_permission_relationship.permission_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE shop (id SERIAL NOT NULL, logo_id UUID DEFAULT NULL, owner_id UUID NOT NULL, uid UUID NOT NULL, name VARCHAR(50) NOT NULL, slug VARCHAR(255) NOT NULL, province_code VARCHAR(255) NOT NULL, province_name VARCHAR(255) NOT NULL, city_code VARCHAR(255) NOT NULL, city_name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AC6A4CA2539B0606 ON shop (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AC6A4CA2F98F144A ON shop (logo_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AC6A4CA27E3C61F9 ON shop (owner_id)');
        $this->addSql('COMMENT ON COLUMN shop.logo_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN shop.owner_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN shop.uid IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE shop_setting (id SERIAL NOT NULL, shop_id UUID NOT NULL, option VARCHAR(50) NOT NULL, value VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9C47F8B24D16C4DD ON shop_setting (shop_id)');
        $this->addSql('COMMENT ON COLUMN shop_setting.shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE user_detail (id SERIAL NOT NULL, user_id UUID NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4B5464AEA76ED395 ON user_detail (user_id)');
        $this->addSql('COMMENT ON COLUMN user_detail.user_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE user_meta (id SERIAL NOT NULL, user_id UUID NOT NULL, key VARCHAR(50) NOT NULL, value VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AD7358FCA76ED395 ON user_meta (user_id)');
        $this->addSql('COMMENT ON COLUMN user_meta.user_id IS \'(DC2Type:uuid)\'');
        $this->addSql('CREATE TABLE "users" (id SERIAL NOT NULL, picture_id UUID DEFAULT NULL, shop_id UUID DEFAULT NULL, uid UUID NOT NULL, email VARCHAR(255) NOT NULL, username VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, is_deleted BOOLEAN DEFAULT false, deleted_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9539B0606 ON "users" (uid)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON "users" (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9F85E0677 ON "users" (username)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9EE45BDBF ON "users" (picture_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E94D16C4DD ON "users" (shop_id)');
        $this->addSql('COMMENT ON COLUMN "users".picture_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN "users".shop_id IS \'(DC2Type:uuid)\'');
        $this->addSql('COMMENT ON COLUMN "users".uid IS \'(DC2Type:uuid)\'');
        $this->addSql('ALTER TABLE bank_account ADD CONSTRAINT FK_53A23E0A4B433DE1 FOREIGN KEY (static_qris_image_id) REFERENCES ewallet_account (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE bank_account ADD CONSTRAINT FK_53A23E0A4D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE cart ADD CONSTRAINT FK_BA388B74584665A FOREIGN KEY (product_id) REFERENCES product (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE ewallet_account ADD CONSTRAINT FK_7BE6F2FA4B433DE1 FOREIGN KEY (static_qris_image_id) REFERENCES ewallet_account (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE ewallet_account ADD CONSTRAINT FK_7BE6F2FA4D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE media_library ADD CONSTRAINT FK_C0571EF5A76ED395 FOREIGN KEY (user_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE media_library ADD CONSTRAINT FK_C0571EF54D16C4DD FOREIGN KEY (shop_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "order" ADD CONSTRAINT FK_F52993984D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "order" ADD CONSTRAINT FK_F52993989395C3F3 FOREIGN KEY (customer_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F098D9F6D38 FOREIGN KEY (order_id) REFERENCES "order" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F094584665A FOREIGN KEY (product_id) REFERENCES product (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_payment_history ADD CONSTRAINT FK_F5FABDFD8D9F6D38 FOREIGN KEY (order_id) REFERENCES "order" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_payment_history ADD CONSTRAINT FK_F5FABDFD5AA1164F FOREIGN KEY (payment_method_id) REFERENCES payment_method (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_payment_history ADD CONSTRAINT FK_F5FABDFD12CB990C FOREIGN KEY (bank_account_id) REFERENCES bank_account (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE order_payment_history ADD CONSTRAINT FK_F5FABDFDB1F1F73F FOREIGN KEY (ewallet_account_id) REFERENCES ewallet_account (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_attribute ADD CONSTRAINT FK_94DA5976727ACA70 FOREIGN KEY (parent_id) REFERENCES product (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_attribute ADD CONSTRAINT FK_94DA59764D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_category ADD CONSTRAINT FK_CDFC7356727ACA70 FOREIGN KEY (parent_id) REFERENCES product_category (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_category ADD CONSTRAINT FK_CDFC73564D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_category_relation ADD CONSTRAINT FK_6176F1614584665A FOREIGN KEY (product_id) REFERENCES product (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_category_relation ADD CONSTRAINT FK_6176F16112469DE2 FOREIGN KEY (category_id) REFERENCES product_category (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE role_permission_relationship ADD CONSTRAINT FK_2D0B0420D60322AC FOREIGN KEY (role_id) REFERENCES role (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE role_permission_relationship ADD CONSTRAINT FK_2D0B0420FED90CCA FOREIGN KEY (permission_id) REFERENCES permission (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE shop ADD CONSTRAINT FK_AC6A4CA2F98F144A FOREIGN KEY (logo_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE shop ADD CONSTRAINT FK_AC6A4CA27E3C61F9 FOREIGN KEY (owner_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE shop_setting ADD CONSTRAINT FK_9C47F8B24D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_detail ADD CONSTRAINT FK_4B5464AEA76ED395 FOREIGN KEY (user_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_meta ADD CONSTRAINT FK_AD7358FCA76ED395 FOREIGN KEY (user_id) REFERENCES "users" (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "users" ADD CONSTRAINT FK_1483A5E9EE45BDBF FOREIGN KEY (picture_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "users" ADD CONSTRAINT FK_1483A5E94D16C4DD FOREIGN KEY (shop_id) REFERENCES shop (uid) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE bank_account DROP CONSTRAINT FK_53A23E0A4B433DE1');
        $this->addSql('ALTER TABLE bank_account DROP CONSTRAINT FK_53A23E0A4D16C4DD');
        $this->addSql('ALTER TABLE cart DROP CONSTRAINT FK_BA388B74584665A');
        $this->addSql('ALTER TABLE ewallet_account DROP CONSTRAINT FK_7BE6F2FA4B433DE1');
        $this->addSql('ALTER TABLE ewallet_account DROP CONSTRAINT FK_7BE6F2FA4D16C4DD');
        $this->addSql('ALTER TABLE media_library DROP CONSTRAINT FK_C0571EF5A76ED395');
        $this->addSql('ALTER TABLE media_library DROP CONSTRAINT FK_C0571EF54D16C4DD');
        $this->addSql('ALTER TABLE "order" DROP CONSTRAINT FK_F52993984D16C4DD');
        $this->addSql('ALTER TABLE "order" DROP CONSTRAINT FK_F52993989395C3F3');
        $this->addSql('ALTER TABLE order_item DROP CONSTRAINT FK_52EA1F098D9F6D38');
        $this->addSql('ALTER TABLE order_item DROP CONSTRAINT FK_52EA1F094584665A');
        $this->addSql('ALTER TABLE order_payment_history DROP CONSTRAINT FK_F5FABDFD8D9F6D38');
        $this->addSql('ALTER TABLE order_payment_history DROP CONSTRAINT FK_F5FABDFD5AA1164F');
        $this->addSql('ALTER TABLE order_payment_history DROP CONSTRAINT FK_F5FABDFD12CB990C');
        $this->addSql('ALTER TABLE order_payment_history DROP CONSTRAINT FK_F5FABDFDB1F1F73F');
        $this->addSql('ALTER TABLE product_attribute DROP CONSTRAINT FK_94DA5976727ACA70');
        $this->addSql('ALTER TABLE product_attribute DROP CONSTRAINT FK_94DA59764D16C4DD');
        $this->addSql('ALTER TABLE product_category DROP CONSTRAINT FK_CDFC7356727ACA70');
        $this->addSql('ALTER TABLE product_category DROP CONSTRAINT FK_CDFC73564D16C4DD');
        $this->addSql('ALTER TABLE product_category_relation DROP CONSTRAINT FK_6176F1614584665A');
        $this->addSql('ALTER TABLE product_category_relation DROP CONSTRAINT FK_6176F16112469DE2');
        $this->addSql('ALTER TABLE role_permission_relationship DROP CONSTRAINT FK_2D0B0420D60322AC');
        $this->addSql('ALTER TABLE role_permission_relationship DROP CONSTRAINT FK_2D0B0420FED90CCA');
        $this->addSql('ALTER TABLE shop DROP CONSTRAINT FK_AC6A4CA2F98F144A');
        $this->addSql('ALTER TABLE shop DROP CONSTRAINT FK_AC6A4CA27E3C61F9');
        $this->addSql('ALTER TABLE shop_setting DROP CONSTRAINT FK_9C47F8B24D16C4DD');
        $this->addSql('ALTER TABLE user_detail DROP CONSTRAINT FK_4B5464AEA76ED395');
        $this->addSql('ALTER TABLE user_meta DROP CONSTRAINT FK_AD7358FCA76ED395');
        $this->addSql('ALTER TABLE "users" DROP CONSTRAINT FK_1483A5E9EE45BDBF');
        $this->addSql('ALTER TABLE "users" DROP CONSTRAINT FK_1483A5E94D16C4DD');
        $this->addSql('DROP TABLE bank_account');
        $this->addSql('DROP TABLE cart');
        $this->addSql('DROP TABLE ewallet_account');
        $this->addSql('DROP TABLE media_library');
        $this->addSql('DROP TABLE media_usage');
        $this->addSql('DROP TABLE "order"');
        $this->addSql('DROP TABLE order_invoice');
        $this->addSql('DROP TABLE order_item');
        $this->addSql('DROP TABLE order_payment_history');
        $this->addSql('DROP TABLE payment_method');
        $this->addSql('DROP TABLE permission');
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE product_attribute');
        $this->addSql('DROP TABLE product_category');
        $this->addSql('DROP TABLE product_category_relation');
        $this->addSql('DROP TABLE product_meta');
        $this->addSql('DROP TABLE product_variant');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE role_permission_relationship');
        $this->addSql('DROP TABLE shop');
        $this->addSql('DROP TABLE shop_setting');
        $this->addSql('DROP TABLE user_detail');
        $this->addSql('DROP TABLE user_meta');
        $this->addSql('DROP TABLE "users"');
    }
}
