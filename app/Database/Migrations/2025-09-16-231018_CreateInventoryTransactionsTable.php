<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryTransactionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'lot_id' => ['type' => 'CHAR', 'constraint' => 36],
            'warehouse_id' => ['type' => 'CHAR', 'constraint' => 36],
            'type' => ['type' => 'ENUM', 'constraint' => ['IN', 'OUT', 'ADJ']],
            'qty_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3'],
            'unit_price' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'tx_date' => ['type' => 'DATE'],
            'ref_type' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'ref_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'note' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('lot_id', 'lots', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('warehouse_id', 'warehouses', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('inventory_transactions');
    }

    public function down()
    {
        $this->forge->dropTable('inventory_transactions');
    }
}