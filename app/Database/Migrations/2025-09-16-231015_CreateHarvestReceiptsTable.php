<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHarvestReceiptsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'contract_id' => ['type' => 'CHAR', 'constraint' => 36],
            'receipt_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true, 'null' => true],
            'gross_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'default' => 0],
            'deduction_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'default' => 0],
            'net_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3'],
            'grade' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'price_per_kg' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'harvested_at' => ['type' => 'DATE', 'null' => true],
            'note' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('harvest_receipts');
    }

    public function down()
    {
        $this->forge->dropTable('harvest_receipts');
    }
}