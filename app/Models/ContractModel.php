<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class ContractModel extends Model
{
    protected $table            = 'contracts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'contract_code',
        'farmer_id',
        'farmer_group_id',
        'variety_id',
        'area_id',
        'season_id',
        'start_date',
        'end_date',
        'land_area',
        'estimated_yield_kg',
        'contract_value',
        'agreed_price_per_kg',
        'group_leader_fee_type',
        'group_leader_fee_value',
        'status',
        'notes'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Callbacks
    protected $beforeInsert = ['generateUUID'];

    protected function generateUUID(array $data)
    {
        $data['data']['id'] = Uuid::uuid4()->toString();
        return $data;
    }

    /**
     * Mengambil semua data kontrak dengan detail dari tabel lain
     */
    public function getAllWithDetails()
    {
        return $this->select('
                contracts.*, 
                farmers.name as farmer_name, 
                varieties.name as variety_name,
                seasons.name as season_name
            ')
            ->join('farmers', 'farmers.id = contracts.farmer_id', 'left')
            ->join('varieties', 'varieties.id = contracts.variety_id', 'left')
            ->join('seasons', 'seasons.id = contracts.season_id', 'left')
            ->orderBy('contracts.created_at', 'DESC')
            ->findAll();
    }
}