<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContractsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'contract_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true, 'null' => true],
            'farmer_id' => ['type' => 'CHAR', 'constraint' => 36],
            'farmer_group_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'variety_id' => ['type' => 'CHAR', 'constraint' => 36],
            'area_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'season_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'start_date' => ['type' => 'DATE', 'null' => true],
            'end_date' => ['type' => 'DATE', 'null' => true],
            'land_area' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => true, 'comment' => 'Luas lahan dalam hektar'],
            'estimated_yield_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'null' => true],
            'contract_value' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0, 'comment' => 'Plafon pinjaman'],
            'agreed_price_per_kg' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['draft', 'approved', 'active', 'harvested', 'settled', 'closed', 'cancelled'], 'default' => 'draft'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('farmer_id', 'farmers', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('farmer_group_id', 'farmer_groups', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('variety_id', 'varieties', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('area_id', 'areas', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('season_id', 'seasons', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('contracts');
    }

    public function down()
    {
        $this->forge->dropTable('contracts');
    }
}