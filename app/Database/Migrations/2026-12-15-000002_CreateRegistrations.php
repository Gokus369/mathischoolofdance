<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Class registrations from the public /register form. */
class CreateRegistrations extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'class_name'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'level'          => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'format'         => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'student_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'date_of_birth'  => ['type' => 'DATE'],
            'guardian_name'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 190],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 40],
            'location'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'preferred_days' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'preferred_time' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'heard_from'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'photo_consent'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'new'],
            'admin_notes'    => ['type' => 'TEXT', 'null' => true],
            'ip_address'     => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->addKey('class_name');
        $this->forge->createTable('registrations', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('registrations', true);
    }
}
