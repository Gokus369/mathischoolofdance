<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreTables extends Migration
{
    public function up(): void
    {
        // ---- Admin users
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 190],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        // ---- Programs (performances, workshops, productions, festivals)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Performance'],
            'summary'      => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'city'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'start_date'   => ['type' => 'DATE'],
            'end_date'     => ['type' => 'DATE', 'null' => true],
            'start_time'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'booking_url'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'is_featured'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['is_published', 'start_date']);
        $this->forge->createTable('programs', true);

        // ---- Gallery
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'caption'      => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Classes'],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'thumb'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'width'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'height'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'program_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'sort_order'   => ['type' => 'INT', 'default' => 0],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['is_published', 'sort_order']);
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('gallery_items', true);

        // ---- Enquiries from the "Book a trial" form
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'phone'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'dance_style' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'age_group'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'message'     => ['type' => 'TEXT', 'null' => true],
            'is_read'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['is_read', 'created_at']);
        $this->forge->createTable('enquiries', true);

        // ---- Key/value site settings
        $this->forge->addField([
            'key'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'value'      => ['type' => 'TEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('key');
        $this->forge->createTable('settings', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('enquiries', true);
        $this->forge->dropTable('gallery_items', true);
        $this->forge->dropTable('programs', true);
        $this->forge->dropTable('users', true);
    }
}
