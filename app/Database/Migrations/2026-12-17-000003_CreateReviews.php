<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Reviews: left by visitors on the website (held for approval) or added by the admin. */
class CreateReviews extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'relation'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'rating'       => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'body'         => ['type' => 'TEXT'],
            'source'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'website'],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'review_date'  => ['type' => 'DATE', 'null' => true],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_featured'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip_address'   => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['is_published', 'review_date']);
        $this->forge->createTable('reviews', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('reviews', true);
    }
}
