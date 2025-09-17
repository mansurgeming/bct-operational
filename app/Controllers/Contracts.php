<?php

namespace App\Controllers;

use App\Models\ContractModel;
use App\Models\FarmerModel;
use App\Models\VarietyModel;
use App\Models\SeasonModel;
use App\Models\AreaModel;
use App\Models\FarmerGroupModel;

class Contracts extends BaseController
{
    protected $model;
    protected $farmerModel;
    protected $varietyModel;
    protected $seasonModel;
    protected $areaModel;
    protected $farmerGroupModel;

    public function __construct()
    {
        $this->model = new ContractModel();
        $this->farmerModel = new FarmerModel();
        $this->varietyModel = new VarietyModel();
        $this->seasonModel = new SeasonModel();
        $this->areaModel = new AreaModel();
        $this->farmerGroupModel = new FarmerGroupModel();
    }

    public function index()
    {
        $data = [
            'contracts' => $this->model->getAllWithDetails(),
        ];
        return view('contracts/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            'farmers' => $this->farmerModel->orderBy('name', 'ASC')->findAll(),
            'varieties' => $this->varietyModel->orderBy('name', 'ASC')->findAll(),
            'seasons' => $this->seasonModel->orderBy('start_date', 'DESC')->findAll(),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
            'farmer_groups' => $this->farmerGroupModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('contracts/form', $data);
    }

    public function create()
    {
        $rules = [
            'contract_code' => 'required|is_unique[contracts.contract_code]',
            'farmer_id' => 'required|is_not_unique[farmers.id]',
            'variety_id' => 'required|is_not_unique[varieties.id]',
            'season_id' => 'required|is_not_unique[seasons.id]',
            'area_id' => 'required|is_not_unique[areas.id]',
            'start_date' => 'required|valid_date',
            'land_area' => 'required|decimal',
            'contract_value' => 'required|decimal',
            'agreed_price_per_kg' => 'required|decimal',
            'group_leader_fee_type' => 'required|in_list[none,percent,fixed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postData = $this->request->getPost();
        
        // Handle nullable and conditional fields
        if (empty($postData['farmer_group_id'])) {
            $postData['farmer_group_id'] = null;
        }
        if ($postData['group_leader_fee_type'] === 'none') {
            $postData['group_leader_fee_value'] = 0;
        }

        $this->model->save($postData);
        return redirect()->to('contracts')->with('success', 'Data kontrak baru berhasil dibuat.');
    }

    public function edit($id = null)
    {
        $contract = $this->model->find($id);
        if (!$contract) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kontrak tidak ditemukan');
        }

        $data = [
            'contract' => $contract,
            'errors' => session('errors'),
            'farmers' => $this->farmerModel->orderBy('name', 'ASC')->findAll(),
            'varieties' => $this->varietyModel->orderBy('name', 'ASC')->findAll(),
            'seasons' => $this->seasonModel->orderBy('start_date', 'DESC')->findAll(),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
            'farmer_groups' => $this->farmerGroupModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('contracts/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'contract_code' => "required|is_unique[contracts.contract_code,id,{$id}]",
            'farmer_id' => 'required|is_not_unique[farmers.id]',
            'variety_id' => 'required|is_not_unique[varieties.id]',
            'season_id' => 'required|is_not_unique[seasons.id]',
            'area_id' => 'required|is_not_unique[areas.id]',
            'start_date' => 'required|valid_date',
            'land_area' => 'required|decimal',
            'contract_value' => 'required|decimal',
            'agreed_price_per_kg' => 'required|decimal',
            'group_leader_fee_type' => 'required|in_list[none,percent,fixed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postData = $this->request->getPost();

        // Handle nullable and conditional fields
        if (empty($postData['farmer_group_id'])) {
            $postData['farmer_group_id'] = null;
        }
        if ($postData['group_leader_fee_type'] === 'none') {
            $postData['group_leader_fee_value'] = 0;
        }
        
        $this->model->update($id, $postData);
        return redirect()->to('contracts')->with('success', 'Data kontrak berhasil diupdate.');
    }

    public function delete($id = null)
    {
        // Sebaiknya, tambahkan pengecekan apakah kontrak sudah memiliki transaksi
        // sebelum dihapus. Untuk saat ini, kita langsung hapus.
        $this->model->delete($id);
        return redirect()->to('contracts')->with('success', 'Data kontrak berhasil dihapus.');
    }
}