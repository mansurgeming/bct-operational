<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLotsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'lot_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'variety_id' => ['type' => 'CHAR', 'constraint' => 36],
            'product_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'contract_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'harvest_receipt_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'harvested_at' => ['type' => 'DATE', 'null' => true],
            'initial_qty_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'null' => true],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('variety_id', 'varieties', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('harvest_receipt_id', 'harvest_receipts', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('lots');
    }

    public function down()
    {
        $this->forge->dropTable('lots');
    }
}