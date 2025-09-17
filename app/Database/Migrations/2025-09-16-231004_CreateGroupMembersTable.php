<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGroupMembersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'group_id' => ['type' => 'CHAR', 'constraint' => 36],
            'farmer_id' => ['type' => 'CHAR', 'constraint' => 36],
            'role' => ['type' => 'ENUM', 'constraint' => ['leader', 'member'], 'default' => 'member'],
            'joined_at' => ['type' => 'DATE', 'null' => true],
            'left_at' => ['type' => 'DATE', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey(['group_id', 'farmer_id']);
        $this->forge->addForeignKey('group_id', 'farmer_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('farmer_id', 'farmers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('group_members');
    }

    public function down()
    {
        $this->forge->dropTable('group_members');
    }
}