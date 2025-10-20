<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250731220611 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $table = $schema->createTable('user_app');

        $table->addColumn('id', 'integer', [
            'autoincrement' => true,
        ]);
        $table->addColumn('email', 'string', [
            'length' => 255,
            'notnull' => true,
        ]);
        $table->addColumn('password', 'string', [
            'length' => 255,
            'notnull' => true,
        ]);
        $table->addColumn('status', 'string', [
            'length' => 50,
            'notnull' => true,
        ]);
        $table->addColumn('created_at', 'datetime_immutable', [
            'notnull' => true,
        ]);
        $table->addColumn('updated_at', 'datetime_immutable', [
            'notnull' => true,
        ]);
        $table->addColumn('roles', 'json', [
            'notnull' => true,
        ]);

        $table->addUniqueIndex(['email'], 'user_uniq_app_email');

        $table->setPrimaryKey(['id']);
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('user_app');
    }
}
