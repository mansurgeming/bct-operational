<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class FarmerModel extends Model
{
    protected $table            = 'farmers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['code', 'name', 'phone', 'area_id', 'address', 'notes', 'status'];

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
     * Mengambil semua data petani dengan nama wilayahnya
     */
    public function getAllWithAreaName()
    {
        return $this->select('farmers.*, areas.name as area_name')
            ->join('areas', 'areas.id = farmers.area_id', 'left')
            ->orderBy('farmers.code', 'ASC')
            ->findAll();
    }
    public function getNonMembers($groupId)
    {
        // Subquery untuk mendapatkan semua ID petani yang sudah jadi anggota
        $subquery = $this->db->table('group_members')
            ->select('farmer_id')
            ->where('group_id', $groupId);

        // Query utama untuk mendapatkan petani yang ID-nya tidak ada di subquery
        return $this->whereNotIn('id', $subquery)
            ->orderBy('name', 'ASC')
            ->findAll();
    }
}