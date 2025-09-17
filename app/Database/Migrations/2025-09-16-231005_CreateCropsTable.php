<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCropsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'code' => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true, 'null' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('crops');
    }

    public function down()
    {
        $this->forge->dropTable('crops');
    }
}