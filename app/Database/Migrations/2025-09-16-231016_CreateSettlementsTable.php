<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettlementsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'contract_id' => ['type' => 'CHAR', 'constraint' => 36, 'unique' => true],
            'total_disbursement' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'total_harvest_value' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'balance' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'settled_at' => ['type' => 'DATE', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'settled'], 'default' => 'pending'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('settlements');
    }

    public function down()
    {
        $this->forge->dropTable('settlements');
    }
}