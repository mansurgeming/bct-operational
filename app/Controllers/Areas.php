<?php

namespace App\Controllers;

use App\Models\AreaModel;

class Areas extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new AreaModel();
    }

    public function index()
    {
        $data = [
            'areas' => $this->model->getAllWithParentName(),
        ];
        return view('areas/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            // Ambil semua area untuk pilihan parent/induk
            'all_areas' => $this->model->orderBy('name', 'ASC')->findAll(),
        ];
        return view('areas/form', $data);
    }

    public function create()
    {
        $rules = [
            'name' => 'required',
            'type' => 'required|in_list[village,district,city,province,other]',
            'parent_id' => 'permit_empty|is_not_unique[areas.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Handle jika parent_id kosong
        $postData = $this->request->getPost();
        if (empty($postData['parent_id'])) {
            $postData['parent_id'] = null;
        }

        $this->model->save($postData);
        return redirect()->to('areas')->with('success', 'Data wilayah berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'area' => $this->model->find($id),
            'errors' => session('errors'),
             // Ambil semua area untuk pilihan parent/induk, kecuali diri sendiri
            'all_areas' => $this->model->where('id !=', $id)->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['area'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Wilayah tidak ditemukan');
        }

        return view('areas/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'name' => 'required',
            'type' => 'required|in_list[village,district,city,province,other]',
            'parent_id' => 'permit_empty|is_not_unique[areas.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Handle jika parent_id kosong
        $postData = $this->request->getPost();
        if (empty($postData['parent_id'])) {
            $postData['parent_id'] = null;
        }

        $this->model->update($id, $postData);
        return redirect()->to('areas')->with('success', 'Data wilayah berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('areas')->with('success', 'Data wilayah berhasil dihapus.');
    }
}