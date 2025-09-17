<?php

namespace App\Controllers;

use App\Models\CultivarGroupModel;
use App\Models\CropModel; // <-- Muat model Crops

class CultivarGroups extends BaseController
{
    protected $model;
    protected $cropModel; // <-- Properti untuk CropModel

    public function __construct()
    {
        $this->model = new CultivarGroupModel();
        $this->cropModel = new CropModel(); // <-- Inisialisasi CropModel
    }

    public function index()
    {
        $data = [
            // Gunakan method JOIN yang baru kita buat
            'cultivar_groups' => $this->model->getAllWithCropName(),
        ];
        return view('cultivar-groups/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            // Ambil semua data crops untuk dropdown
            'crops' => $this->cropModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('cultivar-groups/form', $data);
    }

    public function create()
    {
        $rules = [
            'crop_id' => 'required|is_not_unique[crops.id]',
            'code' => 'required|is_unique[cultivar_groups.code]',
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());
        return redirect()->to('cultivar-groups')->with('success', 'Data Kelompok Kultivar berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'cultivar_group' => $this->model->find($id),
            'errors' => session('errors'),
            // Ambil juga data crops untuk dropdown di halaman edit
            'crops' => $this->cropModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['cultivar_group'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kelompok Kultivar tidak ditemukan');
        }

        return view('cultivar-groups/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'crop_id' => 'required|is_not_unique[crops.id]',
            'code' => "required|is_unique[cultivar_groups.code,id,{$id}]",
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());
        return redirect()->to('cultivar-groups')->with('success', 'Data Kelompok Kultivar berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('cultivar-groups')->with('success', 'Data Kelompok Kultivar berhasil dihapus.');
    }
}