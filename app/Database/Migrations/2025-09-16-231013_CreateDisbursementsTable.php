<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDisbursementsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'contract_id' => ['type' => 'CHAR', 'constraint' => 36],
            'voucher_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true, 'null' => true],
            'stage' => ['type' => 'ENUM', 'constraint' => ['tahap1', 'tahap2']],
            'disbursement_type' => ['type' => 'ENUM', 'constraint' => ['cash', 'goods']],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'disbursed_at' => ['type' => 'DATE'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('disbursements');
    }

    public function down()
    {
        $this->forge->dropTable('disbursements');
    }
}