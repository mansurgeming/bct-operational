<?php

namespace App\Controllers;

use App\Models\FarmerModel;
use App\Models\AreaModel;

class Farmers extends BaseController
{
    protected $model;
    protected $areaModel;

    public function __construct()
    {
        $this->model = new FarmerModel();
        $this->areaModel = new AreaModel();
    }

    public function index()
    {
        $data = [
            'farmers' => $this->model->getAllWithAreaName(),
        ];
        return view('farmers/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('farmers/form', $data);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[farmers.code]',
            'name' => 'required',
            'area_id' => 'required|is_not_unique[areas.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());
        return redirect()->to('farmers')->with('success', 'Data petani berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'farmer' => $this->model->find($id),
            'errors' => session('errors'),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['farmer'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Petani tidak ditemukan');
        }

        return view('farmers/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'code' => "required|is_unique[farmers.code,id,{$id}]",
            'name' => 'required',
            'area_id' => 'required|is_not_unique[areas.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());
        return redirect()->to('farmers')->with('success', 'Data petani berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('farmers')->with('success', 'Data petani berhasil dihapus.');
    }
}