<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFarmerGroupsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'code' => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true, 'null' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'area_id' => ['type' => 'CHAR', 'constraint' => 36],
            'leader_farmer_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'address' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('area_id', 'areas', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('leader_farmer_id', 'farmers', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('farmer_groups');
    }

    public function down()
    {
        $this->forge->dropTable('farmer_groups');
    }
}