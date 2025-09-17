<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class FarmerGroupModel extends Model
{
    protected $table            = 'farmer_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['code', 'name', 'area_id', 'leader_farmer_id', 'address', 'notes', 'status'];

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
     * Mengambil semua data kelompok tani dengan detail nama wilayah dan nama ketua
     */
    public function getAllWithDetails()
    {
        return $this->select('farmer_groups.*, areas.name as area_name, farmers.name as leader_name')
            ->join('areas', 'areas.id = farmer_groups.area_id', 'left')
            ->join('farmers', 'farmers.id = farmer_groups.leader_farmer_id', 'left')
            ->orderBy('farmer_groups.code', 'ASC')
            ->findAll();
    }
}