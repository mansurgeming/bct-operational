<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class CultivarGroupModel extends Model
{
    protected $table            = 'cultivar_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    // Tambahkan crop_id dan parent_id
    protected $allowedFields    = ['crop_id', 'code', 'name', 'parent_id', 'notes', 'status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['generateUUID'];

    protected function generateUUID(array $data)
    {
        $data['data']['id'] = Uuid::uuid4()->toString();
        return $data;
    }

    /**
     * Mengambil semua data dengan nama komoditas (crop)
     */
    public function getAllWithCropName()
    {
        return $this->select('cultivar_groups.*, crops.name as crop_name')
            ->join('crops', 'crops.id = cultivar_groups.crop_id', 'left')
            ->orderBy('cultivar_groups.code', 'ASC')
            ->findAll();
    }
}