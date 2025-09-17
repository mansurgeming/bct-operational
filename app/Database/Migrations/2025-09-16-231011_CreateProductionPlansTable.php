<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductionPlansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'season_id' => ['type' => 'CHAR', 'constraint' => 36],
            'variety_id' => ['type' => 'CHAR', 'constraint' => 36],
            'area_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'plan_code' => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true, 'null' => true],
            'target_kg' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'default' => 0],
            'budget_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['draft', 'approved', 'closed'], 'default' => 'draft'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('season_id', 'seasons', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('variety_id', 'varieties', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('area_id', 'areas', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('production_plans');
    }

    public function down()
    {
        $this->forge->dropTable('production_plans');
    }
}