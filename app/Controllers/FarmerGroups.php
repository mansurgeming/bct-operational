<?php

namespace App\Controllers;

use App\Models\FarmerGroupModel;
use App\Models\AreaModel;
use App\Models\FarmerModel;
use App\Models\GroupMemberModel;


class FarmerGroups extends BaseController
{
    protected $model;
    protected $areaModel;
    protected $farmerModel;
    protected $groupMemberModel;

    public function __construct()
    {
        $this->model = new FarmerGroupModel();
        $this->areaModel = new AreaModel();
        $this->farmerModel = new FarmerModel();
        $this->groupMemberModel = new GroupMemberModel(); 
    }

    public function index()
    {
        $data = [
            'farmer_groups' => $this->model->getAllWithDetails(),
        ];
        return view('farmer-groups/index', $data);
    }

    public function new()
    {
        $data = [
            'errors' => session('errors'),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
            'farmers' => $this->farmerModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('farmer-groups/form', $data);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[farmer_groups.code]',
            'name' => 'required',
            'area_id' => 'required|is_not_unique[areas.id]',
            'leader_farmer_id' => 'permit_empty|is_not_unique[farmers.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postData = $this->request->getPost();
        if (empty($postData['leader_farmer_id'])) {
            $postData['leader_farmer_id'] = null;
        }

        $this->model->save($postData);
        return redirect()->to('farmer-groups')->with('success', 'Data kelompok tani berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $data = [
            'farmer_group' => $this->model->find($id),
            'errors' => session('errors'),
            'areas' => $this->areaModel->orderBy('name', 'ASC')->findAll(),
            'farmers' => $this->farmerModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (empty($data['farmer_group'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kelompok Tani tidak ditemukan');
        }

        return view('farmer-groups/form', $data);
    }

    public function update($id = null)
    {
        $rules = [
            'code' => "required|is_unique[farmer_groups.code,id,{$id}]",
            'name' => 'required',
            'area_id' => 'required|is_not_unique[areas.id]',
            'leader_farmer_id' => 'permit_empty|is_not_unique[farmers.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postData = $this->request->getPost();
        if (empty($postData['leader_farmer_id'])) {
            $postData['leader_farmer_id'] = null;
        }

        $this->model->update($id, $postData);
        return redirect()->to('farmer-groups')->with('success', 'Data kelompok tani berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('farmer-groups')->with('success', 'Data kelompok tani berhasil dihapus.');
    }
    public function show($id = null)
    {
        $group = $this->model
            ->select('farmer_groups.*, areas.name as area_name, farmers.name as leader_name')
            ->join('areas', 'areas.id = farmer_groups.area_id', 'left')
            ->join('farmers', 'farmers.id = farmer_groups.leader_farmer_id', 'left')
            ->find($id);

        if (!$group) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kelompok Tani tidak ditemukan');
        }

        // Pastikan semua variabel ini didefinisikan dengan benar
        $data = [
            'group' => $group,
            'members' => $this->groupMemberModel->getMembersByGroupId($id),
            'non_members' => $this->farmerModel->getNonMembers($id),
            'errors' => session('errors'),
        ];
        
        return view('farmer-groups/show', $data);
    }
    public function addMember($groupId = null)
    {
        $rules = [
            'farmer_id' => "required|is_not_unique[farmers.id]|is_unique[group_members.farmer_id,group_id,{$groupId}]"
        ];
        $messages = [
            'farmer_id' => [
                'is_unique' => 'Petani ini sudah menjadi anggota.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data yang akan di-insert
        $dataToInsert = [
            'group_id' => $groupId,
            'farmer_id' => $this->request->getVar('farmer_id'),
            'role' => 'member',
            'joined_at' => date('Y-m-d'),
        ];

        // Panggil method baru kita yang menggunakan Query Builder
        $this->groupMemberModel->addMember($dataToInsert);

        return redirect()->to('farmer-groups/'. $groupId)->with('success', 'Anggota berhasil ditambahkan.');
    }
    
    // METHOD BARU UNTUK MENGHAPUS ANGGOTA
    public function removeMember($groupId = null, $farmerId = null)
    {
        $this->groupMemberModel
            ->where('group_id', $groupId)
            ->where('farmer_id', $farmerId)
            ->delete();

        return redirect()->to('farmer-groups/'. $groupId)->with('success', 'Anggota berhasil dihapus.');
    }
    
}