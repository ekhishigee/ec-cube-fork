<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260330090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add customer type flag and SME delivery availability flag.';
    }

    public function up(Schema $schema): void
    {
        if ($schema->hasTable('dtb_customer') && !$schema->getTable('dtb_customer')->hasColumn('customer_type')) {
            $this->addSql("ALTER TABLE dtb_customer ADD customer_type VARCHAR(20) DEFAULT 'individual' NOT NULL");
            $this->addSql("UPDATE dtb_customer SET customer_type = 'individual' WHERE customer_type IS NULL OR customer_type = ''");
        }

        if ($schema->hasTable('dtb_delivery') && !$schema->getTable('dtb_delivery')->hasColumn('sme_available')) {
            $this->addSql('ALTER TABLE dtb_delivery ADD sme_available BOOLEAN DEFAULT TRUE NOT NULL');
            $this->addSql('UPDATE dtb_delivery SET sme_available = TRUE WHERE sme_available IS NULL');
        }
    }

    public function down(Schema $schema): void
    {
        if ($schema->hasTable('dtb_customer') && $schema->getTable('dtb_customer')->hasColumn('customer_type')) {
            $this->addSql('ALTER TABLE dtb_customer DROP customer_type');
        }

        if ($schema->hasTable('dtb_delivery') && $schema->getTable('dtb_delivery')->hasColumn('sme_available')) {
            $this->addSql('ALTER TABLE dtb_delivery DROP sme_available');
        }
    }
}

