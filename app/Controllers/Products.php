<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\VarietyModel;

class Products extends BaseController
{
    protected $model;
    protected $varietyModel;

    public function __construct()
    {
        $this->model = new ProductModel();
        $this->varietyModel = new VarietyModel();
    }

    public function index()
    {
        $data = [
            'products' => $this->model->getAllWithVarietyName(),
        ];
        return view('products/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            'varieties' => $this->varietyModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('products/form', $data);
    }

    public function create()
    {
        $rules = [
            'variety_id' => 'required|is_not_unique[varieties.id]',
            'sku' => 'required|is_unique[products.sku]',
            'name' => 'required',
            'unit' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->save($this->request->getPost());
        return redirect()->to('products')->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'product' => $this->model->find($id),
            'errors' => session('errors'),
            'varieties' => $this->varietyModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['product'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        return view('products/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'variety_id' => 'required|is_not_unique[varieties.id]',
            'sku' => "required|is_unique[products.sku,id,{$id}]",
            'name' => 'required',
            'unit' => 'required',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->request->getPost());
        return redirect()->to('products')->with('success', 'Data produk berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('products')->with('success', 'Data produk berhasil dihapus.');
    }
}