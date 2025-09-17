<?php

namespace App\Controllers;

use App\Models\SeasonModel;
// use CodeIgniter\RESTful\ResourceController;

class Seasons extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new SeasonModel();
    }

    /**
     * Halaman utama, menampilkan semua data.
     */
    public function index()
    {
        $data = [
            'seasons' => $this->model->orderBy('name', 'ASC')->findAll(),
        ];
        return view('seasons/index', $data);
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function new()
    {
        $data = [
            'errors' => session('errors'),
        ];
        return view('seasons/form', $data);
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function create()
    {
        $rules = [
            'name' => 'required|is_unique[seasons.name]',
            'start_date' => 'permit_empty|valid_date',
            'end_date' => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save([
            'name' => $this->request->getVar('name'),
            'start_date' => $this->request->getVar('start_date'),
            'end_date' => $this->request->getVar('end_date'),
        ]);

        return redirect()->to('seasons')->with('success', 'Data musim tanam berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit($id = null)
    {
        $data = [
            'season' => $this->model->find($id),
            'errors' => session('errors'),
        ];

        if (empty($data['season'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Musim tanam tidak ditemukan: ' . $id);
        }

        return view('seasons/form', $data);
    }

    /**
     * Mengupdate data di database.
     */
    public function update($id = null)
    {
        $rules = [
            'name' => "required|is_unique[seasons.name,id,{$id}]",
            'start_date' => 'permit_empty|valid_date',
            'end_date' => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'name' => $this->request->getVar('name'),
            'start_date' => $this->request->getVar('start_date'),
            'end_date' => $this->request->getVar('end_date'),
        ]);

        return redirect()->to('seasons')->with('success', 'Data musim tanam berhasil diupdate.');
    }

    /**
     * Menghapus data dari database.
     */
    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('seasons')->with('success', 'Data musim tanam berhasil dihapus.');
    }
}