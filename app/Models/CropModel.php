<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid; // Wajib ada untuk generate ID

class CropModel extends Model
{
    protected $table            = 'crops';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['code', 'name', 'notes', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Callbacks untuk generate UUID otomatis
    protected $beforeInsert = ['generateUUID'];

    protected function generateUUID(array $data)
    {
        $data['data']['id'] = Uuid::uuid4()->toString();
        return $data;
    }
}