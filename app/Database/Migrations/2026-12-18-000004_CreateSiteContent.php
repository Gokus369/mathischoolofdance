<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Editable website text and photos (admin → Edit website).
 * `value` is what visitors see; `draft` holds saved-but-unpublished changes.
 * A key with no row shows the default written in the page template.
 */
class CreateSiteContent extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'key'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'value'      => ['type' => 'MEDIUMTEXT', 'null' => true],
            'draft'      => ['type' => 'MEDIUMTEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('key');
        $this->forge->createTable('site_content', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('site_content', true);
    }
}
