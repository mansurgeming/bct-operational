<?php

namespace App\Controllers;

use App\Models\VarietyModel;
use App\Models\CultivarGroupModel;

class Varieties extends BaseController
{
    protected $model;
    protected $cultivarGroupModel;

    public function __construct()
    {
        $this->model = new VarietyModel();
        $this->cultivarGroupModel = new CultivarGroupModel();
    }

    public function index()
    {
        $data = [
            'varieties' => $this->model->getAllWithCultivarGroupName(),
        ];
        return view('varieties/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            'cultivar_groups' => $this->cultivarGroupModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('varieties/form', $data);
    }

    public function create()
    {
        $rules = [
            'cultivar_group_id' => 'required|is_not_unique[cultivar_groups.id]',
            'code' => 'required|is_unique[varieties.code]',
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());
        return redirect()->to('varieties')->with('success', 'Data varietas berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'variety' => $this->model->find($id),
            'errors' => session('errors'),
            'cultivar_groups' => $this->cultivarGroupModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['variety'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Varietas tidak ditemukan');
        }

        return view('varieties/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'cultivar_group_id' => 'required|is_not_unique[cultivar_groups.id]',
            'code' => "required|is_unique[varieties.code,id,{$id}]",
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());
        return redirect()->to('varieties')->with('success', 'Data varietas berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('varieties')->with('success', 'Data varietas berhasil dihapus.');
    }
}