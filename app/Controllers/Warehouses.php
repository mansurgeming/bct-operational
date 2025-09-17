<?php

namespace App\Controllers;

use App\Models\WarehouseModel;
// use CodeIgniter\RESTful\ResourceController;

class Warehouses extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new WarehouseModel();
    }

    public function index()
    {
        $data = [
            'warehouses' => $this->model->orderBy('code', 'ASC')->findAll(),
        ];
        return view('warehouses/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
        ];
        return view('warehouses/form', $data);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[warehouses.code]|alpha_numeric_punct',
            'name' => 'required|string',
            'location' => 'permit_empty|string',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());

        return redirect()->to('warehouses')->with('success', 'Data gudang berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'warehouse' => $this->model->find($id),
            'errors' => session('errors'),
        ];

        if (empty($data['warehouse'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Gudang tidak ditemukan: ' . $id);
        }

        return view('warehouses/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'code' => "required|is_unique[warehouses.code,id,{$id}]|alpha_numeric_punct",
            'name' => 'required|string',
            'location' => 'permit_empty|string',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());

        return redirect()->to('warehouses')->with('success', 'Data gudang berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('warehouses')->with('success', 'Data gudang berhasil dihapus.');
    }
}