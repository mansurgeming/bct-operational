<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class AreaModel extends Model
{
    protected $table            = 'areas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'type', 'parent_id', 'status'];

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
     * Mengambil semua data area dengan nama induknya (self-join)
     */
    public function getAllWithParentName()
    {
        return $this->select('areas.*, parent_areas.name as parent_name')
            ->join('areas as parent_areas', 'parent_areas.id = areas.parent_id', 'left')
            ->orderBy('areas.name', 'ASC')
            ->findAll();
    }
}