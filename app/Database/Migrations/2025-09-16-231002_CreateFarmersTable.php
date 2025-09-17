<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFarmersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'code' => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true, 'null' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'area_id' => ['type' => 'CHAR', 'constraint' => 36],
            'address' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('area_id', 'areas', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('farmers');
    }

    public function down()
    {
        $this->forge->dropTable('farmers');
    }
}