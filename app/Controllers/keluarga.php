<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KeluargaModel;

class Keluarga extends BaseController
{
    protected $keluargaModel;

    public function __construct()
    {
        $this->keluargaModel = new KeluargaModel();
    }

   public function index()
{
    $keyword = $this->request->getGet('keyword');

    $query = $this->keluargaModel
        ->select('keluarga.*, users.nama AS nama_petugas')
        ->join('users', 'users.id = keluarga.created_by', 'left');

    if ($keyword) {
        $query->groupStart()
            ->like('keluarga.nama', $keyword)
            ->orLike('keluarga.hubungan', $keyword)
            ->groupEnd();
    }

    $query->orderBy("FIELD(keluarga.hubungan, 'Ayah', 'Ibu', 'Kakak', 'Adik', 'ipar', 'Keponakan')", '', false);
    $query->orderBy('keluarga.id', 'ASC');

    return view('keluarga/index', [
        'title'    => 'Data Keluarga',
        'keluarga' => $query->paginate(5, 'keluarga'),
        'pager'    => $this->keluargaModel->pager,
        'keyword'  => $keyword,
    ]);
}

    public function new()
    {
        return view('keluarga/tambah', ['title' => 'Tambah Anggota Keluarga']);
    }

    public function create()
    {
        $rules = [
            'nama'          => 'required|min_length[3]',
            'hubungan'      => 'required',
            'jenis_kelamin' => 'required|in_list[L,P]',
            'tempat_lahir'  => 'permit_empty|max_length[100]',
            'tanggal_lahir' => 'permit_empty|valid_date[Y-m-d]',
            'foto'          => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('foto');
        $namaFoto = null;

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/keluarga', $namaFoto);
        }

        $this->keluargaModel->insert([
            'nama'          => $this->request->getPost('nama'),
            'hubungan'      => $this->request->getPost('hubungan'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => $this->request->getPost('alamat'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir') ?: null,
            'created_by'    => session('user_id'),
            'foto'          => $namaFoto,
        ]);

        return redirect()->to('/keluarga')
            ->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('keluarga/edit', [
            'title'    => 'Edit Anggota Keluarga',
            'keluarga' => $this->keluargaModel->find($id)
        ]);
    }

    public function update($id)
    {
        $rules = [
            'nama'          => 'required|min_length[3]',
            'hubungan'      => 'required',
            'jenis_kelamin' => 'required|in_list[L,P]',
            'tempat_lahir'  => 'permit_empty|max_length[100]',
            'tanggal_lahir' => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->keluargaModel->update($id, [
            'nama'          => $this->request->getPost('nama'),
            'hubungan'      => $this->request->getPost('hubungan'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => $this->request->getPost('alamat'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir') ?: null,
        ]);

        return redirect()->to('/keluarga')
            ->with('success', 'Data keluarga berhasil diperbarui.');
    }

    public function delete($id)
    {
        log_message('info', 'Admin ' . session('nama') . ' menghapus data keluarga ID ' . $id);

        $this->keluargaModel->delete($id);

        return redirect()->to('/keluarga')
            ->with('success', 'Data keluarga berhasil dihapus.');
    }
}