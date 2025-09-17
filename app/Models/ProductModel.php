<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['sku', 'variety_id', 'name', 'unit', 'notes', 'status'];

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
     * Mengambil semua data produk dengan nama varietas
     */
    public function getAllWithVarietyName()
    {
        return $this->select('products.*, varieties.name as variety_name')
            ->join('varieties', 'varieties.id = products.variety_id', 'left')
            ->orderBy('products.sku', 'ASC')
            ->findAll();
    }
}