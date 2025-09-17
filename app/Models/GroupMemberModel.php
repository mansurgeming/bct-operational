<?php

namespace App\Models;

use CodeIgniter\Model;

class GroupMemberModel extends Model
{
    protected $table            = 'group_members';
    // protected $primaryKey       = ['group_id', 'farmer_id']; // Composite primary key
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['group_id', 'farmer_id', 'role', 'joined_at', 'left_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil semua anggota (beserta nama petani) dari sebuah grup
     */
    public function getMembersByGroupId($groupId)
    {
        return $this->select('group_members.*, farmers.name as farmer_name, farmers.code as farmer_code')
            ->join('farmers', 'farmers.id = group_members.farmer_id')
            ->where('group_members.group_id', $groupId)
            ->findAll();
    }
    public function addMember(array $data)
    {
        // Menggunakan Query Builder secara langsung
        return $this->db->table($this->table)->insert($data);
    }
}