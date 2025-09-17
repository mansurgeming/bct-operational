<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContractCostLinesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'contract_id' => ['type' => 'CHAR', 'constraint' => 36],
            'stage' => ['type' => 'ENUM', 'constraint' => ['tahap1', 'tahap2'], 'null' => true],
            'sex' => ['type' => 'ENUM', 'constraint' => ['female', 'male', 'common'], 'default' => 'common'],
            'cost_type' => ['type' => 'ENUM', 'constraint' => ['labor', 'saprodi']],
            'labor_activity' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'saprodi_item' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'qty' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'null' => true],
            'unit' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'unit_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'spent_at' => ['type' => 'DATE', 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('contract_cost_lines');
    }

    public function down()
    {
        $this->forge->dropTable('contract_cost_lines');
    }
}