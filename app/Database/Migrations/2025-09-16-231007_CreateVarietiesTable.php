<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVarietiesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'cultivar_group_id' => ['type' => 'CHAR', 'constraint' => 36],
            'code' => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true, 'null' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'description' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cultivar_group_id', 'cultivar_groups', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('varieties');
    }

    public function down()
    {
        $this->forge->dropTable('varieties');
    }
}