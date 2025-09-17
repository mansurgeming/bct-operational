<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class VarietyModel extends Model
{
    protected $table            = 'varieties';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['cultivar_group_id', 'code', 'name', 'description', 'status'];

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
     * Mengambil semua data varietas dengan nama kelompok kultivar
     */
    public function getAllWithCultivarGroupName()
    {
        return $this->select('varieties.*, cultivar_groups.name as cultivar_group_name')
            ->join('cultivar_groups', 'cultivar_groups.id = varieties.cultivar_group_id', 'left')
            ->orderBy('varieties.code', 'ASC')
            ->findAll();
    }
}