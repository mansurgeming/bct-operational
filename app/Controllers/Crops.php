<?php

namespace App\Controllers;

use App\Models\CropModel;

class Crops extends BaseController // Wajib extend BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new CropModel();
    }

    public function index()
    {
        $data = [
            'crops' => $this->model->orderBy('code', 'ASC')->findAll(),
        ];
        return view('crops/index', $data);
    }

    public function new()
    {
        $data = ['errors' => session('errors')];
        return view('crops/form', $data);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[crops.code]',
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());
        return redirect()->to('crops')->with('success', 'Data komoditas berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'crop' => $this->model->find($id),
            'errors' => session('errors'),
        ];

        if (empty($data['crop'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Komoditas tidak ditemukan: ' . $id);
        }

        return view('crops/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'code' => "required|is_unique[crops.code,id,{$id}]",
            'name' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());
        return redirect()->to('crops')->with('success', 'Data komoditas berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('crops')->with('success', 'Data komoditas berhasil dihapus.');
    }
}